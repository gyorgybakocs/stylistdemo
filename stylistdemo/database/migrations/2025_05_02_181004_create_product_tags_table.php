<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_tags', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->decimal('relevance_score', 3, 2)->default(1.00);
            $table->timestamps();

            $table->primary(['product_id', 'tag_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_tags');
    }
};
