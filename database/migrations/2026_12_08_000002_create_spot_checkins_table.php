<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spot_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spot_id')->constrained('spots')->cascadeOnDelete();
            $table->string('reporter_name', 60);
            $table->string('vibe_tag', 40);
            $table->unsignedTinyInteger('noise_level');
            $table->unsignedSmallInteger('estimated_db');
            $table->unsignedSmallInteger('wifi_mbps')->nullable();
            $table->unsignedTinyInteger('wifi_stability');
            $table->unsignedTinyInteger('outlet_availability');
            $table->unsignedTinyInteger('crowd_level');
            $table->unsignedTinyInteger('checkin_hour')->index();
            $table->string('note', 280)->nullable();
            $table->timestamp('checked_in_at')->index();
            $table->timestamps();

            $table->index(['spot_id', 'checkin_hour']);
            $table->index(['spot_id', 'checked_in_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spot_checkins');
    }
};
