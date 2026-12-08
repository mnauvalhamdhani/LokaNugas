<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spots', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('category', 40)->index();
            $table->string('district', 80)->index();
            $table->string('address', 200);
            $table->time('open_time');
            $table->time('close_time');
            $table->boolean('is_24_hours')->default(false);
            $table->string('power_outlets', 30)->index();
            $table->unsignedSmallInteger('seating_capacity')->default(20);
            $table->string('ac_temp', 30);
            $table->unsignedInteger('coffee_price_min')->default(0);
            $table->text('description')->nullable();

            $table->decimal('avg_noise_db', 5, 1)->default(0)->index();
            $table->decimal('avg_wifi_mbps', 6, 1)->default(0);
            $table->decimal('avg_wifi_stability', 3, 2)->default(0)->index();
            $table->decimal('avg_crowd_level', 3, 2)->default(0);
            $table->decimal('focus_score', 4, 1)->default(0)->index();
            $table->unsignedInteger('checkins_count')->default(0);
            $table->timestamp('last_checkin_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spots');
    }
};
