<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** One line in the admin activity log: who did what, to which record, from which IP. */
class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** Visual icon corresponding to the logged action. */
    public function icon(): string
    {
        return match (true) {
            str_contains($this->action, 'login') => 'check',
            str_contains($this->action, 'logout') => 'logout',
            str_contains($this->action, 'order') => 'cart',
            str_contains($this->action, 'payment') => 'card',
            str_contains($this->action, 'install') => 'server',
            str_contains($this->action, 'custom') => 'wrench',
            str_contains($this->action, 'message') => 'mail',
            str_contains($this->action, 'application') => 'gift',
            str_contains($this->action, 'product') => 'package',
            default => 'bell',
        };
    }

    /** Record an action by the logged-in admin. */
    public static function record(string $action, string $description, ?Model $subject = null, ?array $changes = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'changes' => $changes,
            'ip_address' => request()->ip(),
        ]);
    }
}
