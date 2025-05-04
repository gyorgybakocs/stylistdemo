<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('chat_responses', function (Blueprint $table) {
            if (!Schema::hasColumn('chat_responses', 'metadata')) {
                $table->json('metadata')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('chat_responses', function (Blueprint $table) {
            if (Schema::hasColumn('chat_responses', 'metadata')) {
                $table->dropColumn('metadata');
            }
        });
    }
};
