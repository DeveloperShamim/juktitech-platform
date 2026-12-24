<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Enums\DevStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\CustomRequest;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = CustomRequest::query()->with(['customer', 'order', 'assignee']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('requirements', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($approval = $request->input('approval_status')) {
            $query->where('approval_status', $approval);
        }

        if ($dev = $request->input('dev_status')) {
            $query->where('dev_status', $dev);
        }

        $requests = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.customizations.index', [
            'requests' => $requests,
            'approvalStatuses' => ApprovalStatus::options(),
            'devStatuses' => DevStatus::options(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.customizations.create', [
            'customers' => Customer::query()->orderBy('name')->get(),
            'orders' => Order::query()->latest('id')->take(50)->get(),
            'admins' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'order_id' => ['nullable', 'exists:orders,id'],
            'title' => ['required', 'string', 'max:150'],
            'requirements' => ['required', 'string', 'max:5000'],
            'quoted_amount' => ['nullable', 'integer', 'min:0'],
            'quote_notes' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $customRequest = CustomRequest::create($validated);

        ActivityLog::record('custom_request.create', "Created customization request: {$customRequest->title}", $customRequest);

        return redirect()->route('admin.customizations.show', $customRequest)->with('success', 'Customization request created successfully.');
    }

    public function show(CustomRequest $customization): View
    {
        $customization->load(['customer', 'order', 'assignee']);

        return view('admin.customizations.show', [
            'customRequest' => $customization,
            'approvalStatuses' => ApprovalStatus::options(),
            'devStatuses' => DevStatus::options(),
            'admins' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, CustomRequest $customization): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'requirements' => ['required', 'string'],
            'quoted_amount' => ['nullable', 'integer', 'min:0'],
            'quote_notes' => ['nullable', 'string', 'max:2000'],
            'approval_status' => ['required', Rule::enum(ApprovalStatus::class)],
            'dev_status' => ['required', Rule::enum(DevStatus::class)],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $customization->update($validated);

        ActivityLog::record('custom_request.update', "Updated customization {$customization->title}", $customization);

        return back()->with('success', 'Customization request updated successfully.');
    }
}
