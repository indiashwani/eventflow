<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'is_active',
        'otp_code',
        'otp_expires_at',
        'email_verified_at',
        'last_login_at',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isOrganizer(): bool
    {
        return $this->role === 'organizer';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function organization(): HasOne
    {
        return $this->hasOne(Organization::class, 'owner_id');
    }

    public function teamAssignments(): HasMany
    {
        return $this->hasMany(EventTeamMember::class, 'user_id');
    }

    public function canManageLeads(): bool
    {
        if ($this->isOrganizer()) {
            return true;
        }

        if ($this->isStaff()) {
            return EventTeamMember::withoutGlobalScope('organization')
                ->where('user_id', $this->id)
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->where('role', 'event_manager')
                        ->orWhere('can_delete_leads', true);
                })
                ->exists();
        }

        return false;
    }

    public function canDeleteLeadsFor(Event|int $event): bool
    {
        $eventId = $event instanceof Event ? $event->id : $event;

        if ($this->isOrganizer()) {
            return Event::withoutGlobalScope('organization')
                ->where('id', $eventId)
                ->where('organization_id', $this->organization?->id)
                ->exists();
        }

        if ($this->isStaff()) {
            return EventTeamMember::withoutGlobalScope('organization')
                ->where('user_id', $this->id)
                ->where('event_id', $eventId)
                ->where('is_active', true)
                ->where('can_delete_leads', true)
                ->exists();
        }

        return false;
    }
}
