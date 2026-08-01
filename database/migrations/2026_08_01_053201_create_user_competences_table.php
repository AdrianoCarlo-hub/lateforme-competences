<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_competences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('competence_id')->constrained('competences')->onDelete('cascade');
            $table->enum('type', ['savoir', 'besoin']);
            $table->timestamps();
            
            // Empêcher les doublons
            $table->unique(['user_id', 'competence_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_competences');
    }
};