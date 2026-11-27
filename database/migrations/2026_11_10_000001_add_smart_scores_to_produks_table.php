<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->unsignedTinyInteger('rasa_score')->default(3);
            $table->unsignedTinyInteger('porsi_score')->default(3);
            $table->unsignedTinyInteger('bahan_score')->default(3);
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['rasa_score', 'porsi_score', 'bahan_score']);
        });
    }
};
