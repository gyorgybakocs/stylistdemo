<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('complementary_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('complementary_product_id');
            $table->decimal('compatibility_score', 3, 2)->default(1.00);
            $table->enum('created_by', ['system', 'stylist', 'user'])->default('system');
            $table->timestamps();

            $table->foreign('complementary_product_id')->references('id')->on('products')->onDelete('cascade');
            $table->unique(['product_id', 'complementary_product_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('complementary_products');
    }
};
