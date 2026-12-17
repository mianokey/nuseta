<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('mission_registrations')) {
            Schema::create('mission_registrations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->dateTime('leaves_at');
                $table->timestamps();
                $table->unique(['mission_id', 'user_id']);
            });
        }

        if (! Schema::hasTable('mission_registration_days')) {
            Schema::create('mission_registration_days', function (Blueprint $table) {
                $table->id();
                $table->foreignId('mission_registration_id')->constrained()->cascadeOnDelete();
                $table->date('mission_date');
                $table->boolean('is_present')->default(false);
                $table->boolean('available_for_door_to_door')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasIndex('mission_registration_days', ['mission_registration_id', 'mission_date'], 'unique')) {
            Schema::table('mission_registration_days', function (Blueprint $table) {
                $table->unique(['mission_registration_id', 'mission_date'], 'mreg_day_date_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_registration_days');
        Schema::dropIfExists('mission_registrations');
    }
};
