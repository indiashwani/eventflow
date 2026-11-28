<?php

namespace App\Models;

use App\Models\Concerns\BelongsToOrganization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use BelongsToOrganization, HasFactory;

    protected $fillable = [
        'organization_id',
        'title',
        'slug',
        'category',
        'description',
        'banner_path',
        'contact_email',
        'contact_phone',
        'website_url',
        'venue_name',
        'venue_address',
        'city',
        'state',
        'country',
        'venue_map_url',
        'event_start_at',
        'event_end_at',
        'checkin_opens_time',
        'checkin_closes_time',
        'registration_opens_at',
        'registration_closes_at',
        'max_registrations',
        'approval_mode',
        'require_visitor_email_verification',
        'allow_multiple_registrations',
        'enable_checkout_tracking',
        'confirmation_message',
        'terms_conditions',
        'privacy_consent_text',
        'reminder_preference',
        'reminder_eve_times',
        'custom_form_schema',
        'ticket_categories',
        'gates',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_start_at' => 'datetime',
            'event_end_at' => 'datetime',
            'registration_opens_at' => 'datetime',
            'registration_closes_at' => 'datetime',
            'require_visitor_email_verification' => 'boolean',
            'allow_multiple_registrations' => 'boolean',
            'enable_checkout_tracking' => 'boolean',
            'reminder_eve_times' => 'array',
            'custom_form_schema' => 'array',
            'ticket_categories' => 'array',
            'gates' => 'array',
        ];
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(EventTeamMember::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isRegistrationOpen(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        $now = now();
        if ($this->registration_opens_at && $now->lt($this->registration_opens_at)) {
            return false;
        }
        if ($this->registration_closes_at && $now->gt($this->registration_closes_at)) {
            return false;
        }
        if ($this->max_registrations !== null) {
            $activeCount = $this->registrations()->whereIn('status', ['pending', 'approved'])->count();
            if ($activeCount >= $this->max_registrations) {
                return false;
            }
        }

        return true;
    }

    public function publicUrl(): string
    {
        return route('public.event', [
            'slug' => $this->organization->slug,
            'eventSlug' => $this->slug,
        ]);
    }

    public static function defaultFormSchema(): array
    {
        return [
            ['id' => 'full_name', 'label' => 'Full Name', 'type' => 'text', 'required' => true, 'system' => true, 'placeholder' => 'Enter your full name'],
            ['id' => 'email', 'label' => 'Email Address', 'type' => 'email', 'required' => true, 'system' => true, 'placeholder' => 'you@example.com'],
            ['id' => 'phone', 'label' => 'Mobile Number', 'type' => 'tel', 'required' => true, 'system' => true, 'placeholder' => '+91 98765 43210'],
            ['id' => 'company', 'label' => 'Company / Organization', 'type' => 'text', 'required' => false, 'system' => true, 'placeholder' => 'Acme Corp'],
            ['id' => 'designation', 'label' => 'Designation / Role', 'type' => 'text', 'required' => false, 'system' => true, 'placeholder' => 'Product Manager'],
            ['id' => 'city', 'label' => 'City', 'type' => 'text', 'required' => false, 'system' => true, 'placeholder' => 'Pune'],
        ];
    }

    public static function categories(): array
    {
        return [
            'Business Conference',
            'Corporate Event',
            'Seminar',
            'Workshop',
            'Product Launch',
            'Exhibition',
            'Networking Event',
            'College Event',
            'Concert',
            'Wedding',
            'Birthday Party',
            'Private Party',
        ];
    }
}
