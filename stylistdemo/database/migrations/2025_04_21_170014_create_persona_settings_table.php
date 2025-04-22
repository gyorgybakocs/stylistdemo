<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('persona_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->enum('gender', ['male', 'female', 'nonbinary'])->nullable();
            $table->integer('age')->nullable();
            $table->string('body_type')->nullable();
            $table->integer('height_cm')->nullable();
            $table->string('occupation')->nullable();
            $table->string('lifestyle')->nullable();

            $table->string('preferred_style')->nullable();
            $table->string('favorite_colors')->nullable();
            $table->string('avoid_things')->nullable();
            $table->boolean('open_to_change')->default(true);
            $table->string('brands_or_icons')->nullable();
            $table->string('impressing_who')->nullable();
            $table->enum('tone', ['friendly', 'motivational', 'professional'])->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persona_settings');
    }
};
