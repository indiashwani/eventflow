<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->string('category', 100)->default('Business Conference');
            $table->longText('description')->nullable();
            $table->string('banner_path')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('website_url')->nullable();
            $table->string('venue_name');
            $table->string('venue_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->default('India');
            $table->string('venue_map_url')->nullable();
            $table->timestamp('event_start_at');
            $table->timestamp('event_end_at')->nullable();
            $table->string('checkin_opens_time', 20)->nullable();
            $table->string('checkin_closes_time', 20)->nullable();
            $table->timestamp('registration_opens_at')->nullable();
            $table->timestamp('registration_closes_at')->nullable();
            $table->unsignedInteger('max_registrations')->nullable();
            $table->enum('approval_mode', ['manual', 'auto'])->default('manual');
            $table->boolean('require_visitor_email_verification')->default(false);
            $table->boolean('allow_multiple_registrations')->default(false);
            $table->boolean('enable_checkout_tracking')->default(false);
            $table->text('confirmation_message')->nullable();
            $table->longText('terms_conditions')->nullable();
            $table->text('privacy_consent_text')->nullable();
            $table->enum('reminder_preference', ['both', '10_days', '5_days', '1_day_only', 'none'])->default('both');
            $table->json('reminder_eve_times')->nullable();
            $table->json('custom_form_schema')->nullable();
            $table->json('ticket_categories')->nullable();
            $table->json('gates')->nullable();
            $table->enum('status', ['draft', 'published', 'postponed', 'cancelled', 'completed', 'suspended'])->default('draft')->index();
            $table->timestamps();

            $table->unique(['organization_id', 'slug']);
            $table->index(['organization_id', 'status']);
            $table->index('event_start_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
