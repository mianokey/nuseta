<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_grouping_rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained()->cascadeOnDelete();
            $table->date('mission_date');
            $table->unsignedSmallInteger('group_size');
            $table->string('mode', 30)->default('random');
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['mission_id', 'mission_date']);
        });

        Schema::create('mission_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grouping_round_id')
                ->constrained('mission_grouping_rounds')
                ->cascadeOnDelete();
            $table->string('name', 100);
            $table->unsignedInteger('sort_order')->default(1);
            $table->foreignId('leader_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['grouping_round_id', 'sort_order']);
        });

        Schema::create('mission_group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grouping_round_id')
                ->constrained('mission_grouping_rounds')
                ->cascadeOnDelete();
            $table->foreignId('mission_group_id')
                ->constrained('mission_groups')
                ->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(
                ['grouping_round_id', 'user_id'],
                'mission_group_round_user_unique'
            );

            $table->index(['mission_group_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_group_members');
        Schema::dropIfExists('mission_groups');
        Schema::dropIfExists('mission_grouping_rounds');
    }
};
