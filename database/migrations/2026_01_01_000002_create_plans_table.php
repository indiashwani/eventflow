<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('base_visitor_limit');
            $table->decimal('base_price', 10, 2)->default(0);
            $table->unsignedInteger('increment_step')->default(0);
            $table->decimal('addon_block_price', 10, 2)->default(0);
            $table->unsignedInteger('max_extra_blocks')->default(20);
            $table->unsignedInteger('max_team_members')->default(2);
            $table->unsignedInteger('max_events')->nullable();
            $table->unsignedInteger('validity_days')->default(30);
            $table->boolean('is_trial')->default(false)->index();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('features')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
