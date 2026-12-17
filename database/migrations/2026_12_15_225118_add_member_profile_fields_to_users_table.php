<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('title', 30)->nullable()->after('name');
            $table->string('phone', 32)->nullable()->after('email');
            $table->string('current_location', 160)->nullable()->after('phone');
            $table->string('gender', 16)->nullable()->after('current_location');
            $table->string('membership_type', 32)->nullable()->after('gender');
            $table->string('institution')->nullable()->after('membership_type');
            $table->string('region', 120)->nullable()->after('institution');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'phone',
                'current_location',
                'gender',
                'membership_type',
                'institution',
                'region',
            ]);
        });
    }
};
