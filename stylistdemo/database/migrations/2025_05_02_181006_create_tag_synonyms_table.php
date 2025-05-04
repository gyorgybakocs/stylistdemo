<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tag_synonyms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->string('synonym', 100);
            $table->enum('language', ['hu', 'en']);
            $table->timestamps();

            $table->unique(['synonym', 'language']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tag_synonyms');
    }
};
