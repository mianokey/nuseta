<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->boolean('is_active')->default(false)->after('ends_on');
            $table->index(['is_active', 'registration_open']);
        });
    }

    public function down(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'registration_open']);
            $table->dropColumn('is_active');
        });
    }
};
