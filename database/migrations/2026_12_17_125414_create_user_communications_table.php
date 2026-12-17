<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_communications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('channel', 20); // SMS, EMAIL
            $table->string('recipient', 255);
            $table->string('subject')->nullable();
            $table->longText('message');

            $table->string('status', 20)->default('PENDING');

            $table->string('provider', 50)->nullable();
            $table->string('provider_message_id')->nullable();

            $table->json('provider_response')->nullable();
            $table->text('error_message')->nullable();

            $table->timestamp('sent_at')->nullable();

            $table->timestamps();

            $table->index(
                ['user_id', 'created_at'],
                'user_communications_user_history_index'
            );

            $table->index(
                ['channel', 'status'],
                'user_communications_channel_status_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_communications');
    }
};
