<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::table('exhibitions', function (Blueprint $table) {
            $table->dropForeign(['museum_id']);
        });


        Schema::table('exhibitions', function (Blueprint $table) {
            $table->foreign('museum_id')
                ->references('id')
                ->on('museums')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('exhibitions', function (Blueprint $table) {
            $table->dropForeign(['museum_id']);
            $table->foreign('museum_id')
                ->references('id')
                ->on('museums');
        });
    }
};
