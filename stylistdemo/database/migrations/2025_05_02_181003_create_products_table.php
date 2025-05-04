<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('currency', 3)->default('HUF');
            $table->string('product_url', 512);
            $table->string('affiliate_url', 512);
            $table->string('image_url', 512);
            $table->enum('gender', ['male', 'female', 'unisex']);
            $table->boolean('available')->default(true);
            $table->timestamps();

            $table->index('available');
            $table->index('gender');
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
