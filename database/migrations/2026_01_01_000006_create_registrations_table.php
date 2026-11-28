<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('reference_code', 40)->unique();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone', 30)->index();
            $table->string('company')->nullable();
            $table->string('designation')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('ticket_category', 80)->default('General');
            $table->json('form_responses')->nullable();
            $table->string('photo_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'declined', 'cancelled', 'waitlisted'])->default('pending')->index();
            $table->string('approval_token', 80)->unique()->nullable();
            $table->timestamp('approval_token_expires_at')->nullable();
            $table->string('verification_token', 80)->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->text('signed_token')->nullable();
            $table->string('qr_token_hash', 64)->unique()->nullable();
            $table->string('qr_image_path')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('declined_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('declined_at')->nullable();
            $table->string('decline_reason')->nullable();
            $table->timestamp('checked_in_at')->nullable()->index();
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('checked_in_gate', 100)->nullable();
            $table->timestamp('checked_out_at')->nullable();
            $table->timestamp('reminder_10d_sent_at')->nullable();
            $table->timestamp('reminder_5d_sent_at')->nullable();
            $table->timestamp('reminder_1d_morning_sent_at')->nullable();
            $table->timestamp('reminder_1d_afternoon_sent_at')->nullable();
            $table->timestamp('reminder_1d_evening_sent_at')->nullable();
            $table->boolean('consent_accepted')->default(true);
            $table->timestamps();

            $table->index(['organization_id', 'event_id', 'status']);
            $table->index(['event_id', 'email']);
            $table->index(['event_id', 'phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
