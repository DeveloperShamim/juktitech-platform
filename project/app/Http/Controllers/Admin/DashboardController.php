<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApprovalStatus;
use App\Enums\InstallationStatus;
use App\Enums\MessageStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReviewStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CampaignApplication;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\CustomRequest;
use App\Models\Installation;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $canSeeSales = $user?->can('dashboard.sales') ?? false;

        $stats = [
            'total_orders' => Order::query()->count(),
            'total_customers' => Customer::query()->count(),
            'revenue' => $canSeeSales ? (int) Payment::query()->where('status', PaymentStatus::Verified)->sum('amount') : null,
            'pending_installations' => Installation::query()
                ->whereIn('status', [InstallationStatus::Pending, InstallationStatus::InProgress, InstallationStatus::Testing])
                ->count(),
            'customization_requests' => CustomRequest::query()
                ->where('approval_status', ApprovalStatus::Pending)
                ->count(),
            'pending_applications' => CampaignApplication::query()->where('review_status', ReviewStatus::New)->count(),
            'unread_messages' => ContactMessage::query()->where('status', MessageStatus::New)->count(),
        ];

        $chartBars = [];
        if ($canSeeSales) {
            $now = Carbon::now()->startOfMonth();
            $monthData = [];

            for ($i = 5; $i >= 0; $i--) {
                $monthStart = $now->copy()->subMonths($i);
                $monthEnd = $monthStart->copy()->endOfMonth();
                $label = $monthStart->format('M');

                $amount = (int) Payment::query()
                    ->where('status', PaymentStatus::Verified)
                    ->where(function ($q) use ($monthStart, $monthEnd) {
                        $q->whereBetween('paid_at', [$monthStart, $monthEnd])
                            ->orWhere(function ($q2) use ($monthStart, $monthEnd) {
                                $q2->whereNull('paid_at')->whereBetween('created_at', [$monthStart, $monthEnd]);
                            });
                    })
                    ->sum('amount');

                $monthData[] = [
                    'month' => $label,
                    'amount' => $amount,
                ];
            }

            $maxAmount = max(array_column($monthData, 'amount'));
            foreach ($monthData as $item) {
                $height = 0;
                if ($maxAmount > 0 && $item['amount'] > 0) {
                    $height = max(10, (int) round(($item['amount'] / $maxAmount) * 100));
                }

                $chartBars[] = [
                    'month' => $item['month'],
                    'amount' => $item['amount'],
                    'height' => $height,
                ];
            }
        }

        $activity = ActivityLog::query()
            ->with('user')
            ->latest('id')
            ->limit(6)
            ->get();

        $recentOrders = Order::query()
            ->with(['customer', 'items.package', 'items.product'])
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'chartBars' => $chartBars,
            'activity' => $activity,
            'recentOrders' => $recentOrders,
            'canSeeSales' => $canSeeSales,
        ]);
    }
}
