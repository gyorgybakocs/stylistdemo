<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chat_responses', function (Blueprint $table) {
            $table->id();
            $table->uuid('message_id')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('guest_token', 36)->nullable()->index();
            $table->text('question');
            $table->longText('response')->nullable();
            $table->string('persona')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed', 'error'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_responses');
    }
};
