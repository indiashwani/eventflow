<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registration extends Model
{
    use BelongsToOrganization, HasFactory;

    protected $fillable = [
        'organization_id',
        'event_id',
        'reference_code',
        'full_name',
        'email',
        'phone',
        'company',
        'designation',
        'city',
        'ticket_category',
        'form_responses',
        'photo_path',
        'status',
        'approval_token',
        'approval_token_expires_at',
        'verification_token',
        'email_verified_at',
        'signed_token',
        'qr_token_hash',
        'qr_image_path',
        'approved_by',
        'approved_at',
        'declined_by',
        'declined_at',
        'decline_reason',
        'checked_in_at',
        'checked_in_by',
        'checked_in_gate',
        'checked_out_at',
        'reminder_10d_sent_at',
        'reminder_5d_sent_at',
        'reminder_1d_morning_sent_at',
        'reminder_1d_afternoon_sent_at',
        'reminder_1d_evening_sent_at',
        'consent_accepted',
    ];

    protected function casts(): array
    {
        return [
            'form_responses' => 'array',
            'approval_token_expires_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'declined_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'reminder_10d_sent_at' => 'datetime',
            'reminder_5d_sent_at' => 'datetime',
            'reminder_1d_morning_sent_at' => 'datetime',
            'reminder_1d_afternoon_sent_at' => 'datetime',
            'reminder_1d_evening_sent_at' => 'datetime',
            'consent_accepted' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function declinedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'declined_by');
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    public function latestEmailLog()
    {
        return $this->hasOne(EmailLog::class)->latestOfMany();
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isCheckedIn(): bool
    {
        return $this->checked_in_at !== null;
    }
}
