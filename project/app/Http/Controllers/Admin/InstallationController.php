<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InstallationStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Installation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstallationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Installation::query()->with(['order.customer', 'product', 'assignee']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('domain', 'like', "%{$search}%")
                    ->orWhere('hosting_provider', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($oq) use ($search) {
                        $oq->where('order_number', 'like', "%{$search}%")
                            ->orWhereHas('customer', function ($cq) use ($search) {
                                $cq->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $installations = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.installations.index', [
            'installations' => $installations,
            'statuses' => InstallationStatus::options(),
        ]);
    }

    public function show(Installation $installation): View
    {
        $installation->load(['order.customer', 'order.items', 'product', 'assignee']);

        return view('admin.installations.show', [
            'installation' => $installation,
            'statuses' => InstallationStatus::options(),
            'admins' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Installation $installation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(InstallationStatus::class)],
            'domain' => ['nullable', 'string', 'max:255'],
            'hosting_provider' => ['nullable', 'string', 'max:100'],
            'access_notes' => ['nullable', 'string'],
            'delivery_notes' => ['nullable', 'string'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $updates = $validated;

        if ($validated['status'] === InstallationStatus::InProgress->value && ! $installation->started_at) {
            $updates['started_at'] = now();
        }

        if ($validated['status'] === InstallationStatus::Completed->value && ! $installation->completed_at) {
            $updates['completed_at'] = now();
        }

        $installation->update($updates);

        ActivityLog::record('installation.update', "Updated installation for order #{$installation->order?->order_number} to {$installation->status->label()}", $installation);

        return back()->with('success', 'Installation details updated successfully.');
    }
}
