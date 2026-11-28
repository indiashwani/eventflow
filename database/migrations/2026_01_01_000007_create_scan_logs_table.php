<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('registration_id')->nullable()->constrained('registrations')->nullOnDelete();
            $table->foreignId('scanned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('gate_name', 100)->default('Main Gate');
            $table->string('raw_token_hash', 64)->nullable()->index();
            $table->enum('result', ['valid', 'duplicate', 'invalid', 'manual_checkin', 'checkout'])->index();
            $table->string('message');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('scanned_at')->useCurrent()->index();
            $table->timestamps();

            $table->index(['event_id', 'result']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_logs');
    }
};
