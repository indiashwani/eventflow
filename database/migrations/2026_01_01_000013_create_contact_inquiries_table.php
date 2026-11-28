<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('email', 150)->index();
            $table->string('phone', 30);
            $table->string('event_type', 100)->nullable();
            $table->date('event_date')->nullable();
            $table->string('estimated_visitors', 60)->nullable();
            $table->text('message');
            $table->string('source_page', 60)->default('homepage');
            $table->enum('status', ['new', 'contacted', 'resolved'])->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
    }
};
