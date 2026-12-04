<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Tabel Conversations
        |--------------------------------------------------------------------------
        */

        Schema::create('conversations', function (Blueprint $table) {

            $table->id();

            $table->enum('type', [
                'admin_support',
                'vendor_chat'
            ])->default('vendor_chat');

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('shop_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamp('last_message_at')
                ->nullable();

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Tabel Messages
        |--------------------------------------------------------------------------
        */

        Schema::create('messages', function (Blueprint $table) {

            $table->id();

            $table->foreignId('conversation_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->text('body');

            $table->boolean('is_read')
                ->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');

        Schema::dropIfExists('conversations');
    }
};