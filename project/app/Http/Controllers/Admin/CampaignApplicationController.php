<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReviewStatus;
use App\Enums\SelectionStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CampaignApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CampaignApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $query = CampaignApplication::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($review = $request->input('review_status')) {
            $query->where('review_status', $review);
        }

        if ($selection = $request->input('selection_status')) {
            $query->where('selection_status', $selection);
        }

        $applications = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.campaign.index', [
            'applications' => $applications,
            'reviewStatuses' => ReviewStatus::options(),
            'selectionStatuses' => SelectionStatus::options(),
        ]);
    }

    public function show(CampaignApplication $application): View
    {
        return view('admin.campaign.show', [
            'application' => $application,
            'reviewStatuses' => ReviewStatus::options(),
            'selectionStatuses' => SelectionStatus::options(),
        ]);
    }

    public function update(Request $request, CampaignApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'review_status' => ['required', Rule::enum(ReviewStatus::class)],
            'selection_status' => ['required', Rule::enum(SelectionStatus::class)],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $application->update($validated);

        ActivityLog::record('application.update', "Updated campaign application {$application->reference}", $application);

        return redirect()->route('admin.campaign.show', $application)->with('success', 'Application updated successfully.');
    }

    public function destroy(CampaignApplication $application): RedirectResponse
    {
        $ref = $application->reference;
        $application->delete();

        ActivityLog::record('application.delete', "Deleted campaign application {$ref}");

        return redirect()->route('admin.campaign.index')->with('success', 'Application deleted successfully.');
    }
}
