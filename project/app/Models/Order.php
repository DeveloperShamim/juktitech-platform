<?php

namespace App\Models;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Jobs\SendServerPurchaseEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'source' => OrderSource::class,
            'status' => OrderStatus::class,
            'payment_status' => OrderPaymentStatus::class,
            'subtotal' => 'integer',
            'discount' => 'integer',
            'total' => 'integer',
            'confirmed_at' => 'datetime',
            'delivered_at' => 'datetime',
            'tracking' => 'array',
            'purchase_tracked_at' => 'datetime',
        ];
    }

    public static function newOrderNumber(): string
    {
        $year = now()->format('Y');
        $count = self::withTrashed()->whereYear('created_at', $year)->count() + 1;

        do {
            $number = 'JT-'.$year.'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
            $count++;
        } while (self::withTrashed()->where('order_number', $number)->exists());

        return $number;
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = self::newOrderNumber();
            }
        });

        // A sale is reported to Meta and GA4 only once its payment is verified (payment
        // status becomes Paid), never when the order is placed, and only once per order.
        static::updated(function (Order $order) {
            if ($order->wasChanged('payment_status')
                && $order->payment_status === OrderPaymentStatus::Paid
                && $order->purchase_tracked_at === null) {
                $order->forceFill(['purchase_tracked_at' => now()])->saveQuietly();
                SendServerPurchaseEvent::dispatchAfterResponse($order->id, (array) ($order->tracking ?? []));
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function installation(): HasOne
    {
        return $this->hasOne(Installation::class);
    }

    public function customRequests(): HasMany
    {
        return $this->hasMany(CustomRequest::class);
    }
}
