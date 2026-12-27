<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Support\AdminPermissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * Employees: staff profiles, their admin logins and the role that decides what each can open.
 * Only a Super Admin can change a Super Admin or give someone that role, and nobody can lock themselves out.
 */
class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->input('status', 'current');
        $query = User::query()->with('roles');

        match ($status) {
            'active' => $query->where('is_active', true),
            'inactive' => $query->where('is_active', false),
            'removed' => $query->onlyTrashed(),
            default => null,
        };

        if ($role = $request->input('role')) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $role));
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        return view('admin.employees.index', [
            'employees' => $query->orderBy('name')->paginate(20)->withQueryString(),
            'roles' => Role::query()->orderBy('name')->pluck('name'),
            'status' => $status,
            'counts' => [
                'active' => User::query()->where('is_active', true)->count(),
                'inactive' => User::query()->where('is_active', false)->count(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.employees.create', [
            'roles' => $this->assignableRoles($request->user()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            ...$this->profileRules(),
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in($this->assignableRoles($request->user())->all())],
            'password' => ['required', 'confirmed', Password::min(10)],
            'is_active' => ['boolean'],
            'send_login_email' => ['boolean'],
        ], $this->messages());

        $employee = User::create([
            ...collect($validated)->only($this->profileFields())->all(),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'is_active' => $request->boolean('is_active', true),
        ]);
        $employee->syncRoles([$validated['role']]);

        ActivityLog::record('employee.create', "Added employee {$employee->name} ({$validated['role']})", $employee);

        $message = "{$employee->name} was added. They can log in at ".route('admin.login').' with '.$employee->email.'.';
        if ($request->boolean('send_login_email')) {
            $message .= $this->sendLoginEmail($employee, $validated['password'], false)
                ? ' Their login details were emailed to them.'
                : ' The login email could not be sent, so please give them the details yourself.';
        }

        return redirect()->route('admin.employees.show', $employee)->with('success', $message);
    }

    public function show(User $employee): View
    {
        $descriptions = AdminPermissions::all();

        return view('admin.employees.show', [
            'employee' => $employee->load('roles'),
            'permissions' => $employee->isSuperAdmin()
                ? collect(['Everything in the admin panel'])
                : $employee->getAllPermissions()->pluck('name')->map(fn (string $name) => $descriptions[$name] ?? $name)->sort()->values(),
            'activity' => ActivityLog::query()->where('user_id', $employee->id)->latest('id')->limit(15)->get(),
            'canChange' => ! $employee->isSuperAdmin() || request()->user()->isSuperAdmin(),
            'isSelf' => request()->user()->is($employee),
        ]);
    }

    public function edit(Request $request, User $employee): View
    {
        $this->authorizeTarget($request->user(), $employee);

        return view('admin.employees.edit', [
            'employee' => $employee->load('roles'),
            'roles' => $this->assignableRoles($request->user()),
            'isSelf' => $request->user()->is($employee),
        ]);
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        $actor = $request->user();
        $this->authorizeTarget($actor, $employee);
        $isSelf = $actor->is($employee);

        $validated = $request->validate([
            ...$this->profileRules(),
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($employee->id)],
            'role' => [$isSelf ? 'nullable' : 'required', Rule::in($this->assignableRoles($actor)->all())],
            'is_active' => ['boolean'],
        ], $this->messages());

        $employee->fill(collect($validated)->only($this->profileFields())->all());
        $employee->email = strtolower(trim($validated['email']));

        // Nobody can turn off their own access or change their own role, so they can't lock themselves out.
        if (! $isSelf) {
            $employee->is_active = $request->boolean('is_active');
        }
        $employee->save();

        if (! $isSelf && $employee->getRoleNames()->first() !== $validated['role']) {
            $oldRole = $employee->getRoleNames()->first() ?? 'no role';
            $employee->syncRoles([$validated['role']]);
            ActivityLog::record('employee.role', "Changed {$employee->name}'s role from {$oldRole} to {$validated['role']}", $employee);
        }

        if (! $employee->is_active) {
            $this->endSessions($employee);
        }

        ActivityLog::record('employee.update', "Updated employee {$employee->name}", $employee);

        return redirect()->route('admin.employees.show', $employee)->with('success', 'Employee updated.');
    }

    /** Sets a new password for an employee and signs them out everywhere. */
    public function updatePassword(Request $request, User $employee): RedirectResponse
    {
        $this->authorizeTarget($request->user(), $employee);

        if ($request->user()->is($employee)) {
            return redirect()->route('admin.password.edit')->with('error', 'Change your own password here, on My account.');
        }

        $validated = $request->validateWithBag('password', [
            'password' => ['required', 'confirmed', Password::min(10)],
            'send_login_email' => ['boolean'],
        ]);

        $employee->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();
        $this->endSessions($employee);

        ActivityLog::record('employee.password', "Set a new password for {$employee->name}", $employee);

        $message = "New password set for {$employee->name}. They were signed out of every browser.";
        if ($request->boolean('send_login_email')) {
            $message .= $this->sendLoginEmail($employee, $validated['password'], true)
                ? ' The new password was emailed to them.'
                : ' The email could not be sent, so please give them the password yourself.';
        }

        return redirect()->route('admin.employees.show', $employee)->with('success', $message);
    }

    /** Removes an employee so they can no longer log in. They can be restored later. */
    public function destroy(Request $request, User $employee): RedirectResponse
    {
        $this->authorizeTarget($request->user(), $employee);

        if ($request->user()->is($employee)) {
            return back()->with('error', 'You cannot remove your own account.');
        }

        if ($employee->isSuperAdmin() && User::role(User::SUPER_ADMIN)->count() <= 1) {
            return back()->with('error', 'This is the only Super Admin, so it cannot be removed.');
        }

        // Free the email address so it can be given to someone else; restore puts it back.
        $employee->forceFill(['email' => $employee->originalEmail().User::REMOVED_EMAIL_MARKER.$employee->id])->save();
        $employee->delete();
        $this->endSessions($employee);

        ActivityLog::record('employee.delete', "Removed employee {$employee->name}", $employee);

        return redirect()->route('admin.employees.index')->with('success', "{$employee->name} was removed and can no longer log in.");
    }

    public function restore(Request $request, int $employee): RedirectResponse
    {
        $user = User::onlyTrashed()->findOrFail($employee);
        $this->authorizeTarget($request->user(), $user);

        $email = $user->originalEmail();
        if (User::withTrashed()->where('email', $email)->whereKeyNot($user->id)->exists()) {
            return back()->with('error', "{$email} is now used by another account, so {$user->name} can't be restored with it.");
        }

        $user->restore();
        $user->forceFill(['email' => $email, 'is_active' => false])->save();

        ActivityLog::record('employee.restore', "Restored employee {$user->name}", $user);

        return redirect()->route('admin.employees.edit', $user)->with('success', "{$user->name} was restored as inactive. Check their role, then tick Active to let them log in again.");
    }

    /** @return Collection<int, string> */
    private function assignableRoles(User $actor): Collection
    {
        return Role::query()->orderBy('name')->pluck('name')
            ->reject(fn (string $name) => $name === User::SUPER_ADMIN && ! $actor->isSuperAdmin())
            ->values();
    }

    private function authorizeTarget(User $actor, User $employee): void
    {
        abort_if($employee->isSuperAdmin() && ! $actor->isSuperAdmin(), 403, 'Only a Super Admin can change a Super Admin.');
    }

    /** @return list<string> */
    private function profileFields(): array
    {
        return ['name', 'phone', 'designation', 'department', 'joined_on', 'address', 'notes'];
    }

    /** @return array<string, list<string>> */
    private function profileRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'designation' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:100'],
            'joined_on' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    private function messages(): array
    {
        return [
            'email.unique' => 'Another employee already uses this email address.',
            'role.in' => 'Choose a role from the list.',
        ];
    }

    private function endSessions(User $employee): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $employee->id)->delete();
        }
    }

    private function sendLoginEmail(User $employee, string $password, bool $isReset): bool
    {
        $site = config('site.name', config('app.name'));
        $body = implode("\n", [
            "Hello {$employee->name},",
            '',
            $isReset
                ? "Your password for the {$site} admin panel was changed."
                : "An account was created for you on the {$site} admin panel.",
            '',
            'Log in: '.route('admin.login'),
            'Email: '.$employee->email,
            'Password: '.$password,
            '',
            'Please change this password after you log in: click your name at the top right, then My account.',
        ]);

        try {
            Mail::raw($body, function ($message) use ($employee, $site, $isReset) {
                $message->to($employee->email)->subject("[{$site}] ".($isReset ? 'Your new admin password' : 'Your admin login'));
            });

            return true;
        } catch (\Throwable $e) {
            Log::warning('Employee login email failed: '.$e->getMessage());

            return false;
        }
    }
}
