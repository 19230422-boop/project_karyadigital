<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smart_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('smart_import_id')->constrained()->cascadeOnDelete();
            $table->string('respondent_name');
            $table->json('ratings');
            $table->json('utilities');
            $table->json('scores');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smart_responses');
    }
};
