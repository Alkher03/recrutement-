<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // Foreign key vers la table jobs
           $table->foreignId('job_id')
      ->nullable()
      ->constrained('jobs')
      ->nullOnDelete();



            // Informations du candidat
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();

            // CV ou lettre de motivation
            $table->string('cv_path')->nullable();
            $table->string('cover_letter_path')->nullable();

            // Poste ciblé
            $table->string('position')->nullable();

            // Statut
            $table->enum('status', ['pending', 'reviewed', 'accepted', 'rejected'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
