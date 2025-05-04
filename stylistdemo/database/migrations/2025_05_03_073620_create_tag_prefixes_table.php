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
        Schema::create('tag_prefixes', function (Blueprint $table) {
            $table->id();
            $table->string('prefix', 50);
            $table->string('language', 5)->default('hu');
            $table->string('prefix_en', 50)->nullable();
            $table->string('type', 30)->default('color');
            $table->timestamps();

            $table->unique(['prefix', 'language', 'type'], 'tag_prefixes_unique');
            $table->index(['language', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tag_prefixes');
    }
};
