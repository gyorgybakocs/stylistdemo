<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void // Added return type hint
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // Hungarian or base name
            $table->string('name_en', 100); // English name
            // Define the allowed types, including the new ones
            $table->enum('type', [
                'color',    // e.g., red, blue
                'fit',      // e.g., slim, loose, regular
                'style',    // e.g., casual, elegant, streetwear
                'pattern',  // e.g., striped, floral << NEW
                'material', // e.g., cotton, leather
                'detail',   // e.g., lightweight, hooded, button-up << NEW
                'season',   // e.g., summer, winter
                'brand',    // e.g., Nike, Gucci
                // Keep 'occasion' and 'other' if you plan to use them, otherwise remove
                'occasion', // e.g., party, work (if needed)
                'other'     // Generic fallback type (use sparingly)
            ])->comment('The category/type of the tag'); // Added comment
            $table->string('slug', 100)->unique(); // Unique slug for referencing
            $table->timestamps();

            // Add unique constraint for name+type combination to avoid duplicates like ('red', 'color') and ('red', 'style')
            $table->unique(['name', 'type']);
            // Indexing the type column can improve performance when filtering by type
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void // Added return type hint
    {
        Schema::dropIfExists('tags');
    }
};
