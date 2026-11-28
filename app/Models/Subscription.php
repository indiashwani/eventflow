<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use BelongsToOrganization, HasFactory;

    protected $fillable = [
        'organization_id',
        'plan_id',
        'extra_blocks',
        'total_visitor_quota',
        'used_visitors',
        'amount_paid',
        'gst_amount',
        'discount_amount',
        'coupon_code',
        'payment_gateway_id',
        'status',
        'is_trial',
        'starts_at',
        'expires_at',
        'trial_ends_at',
        'purge_warning_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid' => 'decimal:2',
            'gst_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'is_trial' => 'boolean',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'trial_ends_at' => 'datetime',
            'purge_warning_sent_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function isCurrentlyActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $cutoff = $this->is_trial ? ($this->trial_ends_at ?? $this->expires_at) : $this->expires_at;

        return $cutoff === null || $cutoff->isFuture();
    }

    public function effectiveEndDate()
    {
        return $this->is_trial ? ($this->trial_ends_at ?? $this->expires_at) : $this->expires_at;
    }

    public function remainingQuota(): int
    {
        return max(0, $this->total_visitor_quota - $this->used_visitors);
    }
}
