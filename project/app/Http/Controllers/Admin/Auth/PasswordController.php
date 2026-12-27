<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Lets the signed-in admin change their own password and login email.
 */
class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('admin.account.password');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password:web'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(10)],
        ], [
            'current_password.current_password' => 'Your current password is not correct.',
            'password.different' => 'Choose a password that is different from your current one.',
        ]);

        $user = $request->user();
        $user->forceFill(['password' => Hash::make($request->string('password'))])->save();

        // Sign out other browsers that were using the old password.
        Auth::logoutOtherDevices($request->string('password'));

        ActivityLog::record('password_changed', $user->name.' changed their password', $user);

        return redirect()->route('admin.password.edit')->with('success', 'Your password was changed.');
    }

    public function updateEmail(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validateWithBag('email', [
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'email_current_password' => ['required', 'current_password:web'],
        ], [
            'email.unique' => 'Another admin already uses this email address.',
            'email_current_password.current_password' => 'Your current password is not correct.',
        ]);

        $oldEmail = $user->email;
        $user->forceFill(['email' => strtolower(trim($validated['email']))])->save();

        ActivityLog::record('email_changed', $user->name.' changed their login email from '.$oldEmail.' to '.$user->email, $user);

        return redirect()->route('admin.password.edit')->with('success', 'Your login email is now '.$user->email.'. Use it next time you log in.');
    }
}
