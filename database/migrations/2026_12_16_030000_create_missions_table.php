<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('scope', 20)->index();
            $table->string('chapter', 160)->nullable();
            $table->string('theme', 220);
            $table->string('location', 180);
            $table->string('slogan', 220)->nullable();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->boolean('registration_open')->default(false);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['registration_open', 'starts_on', 'ends_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
