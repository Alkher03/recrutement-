<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Ajoute le token s'il n'existe pas
            if (!Schema::hasColumn('applications', 'token')) {
                $table->string('token')->unique()->nullable()->after('id');
            }
            
            // Ajoute status_updated_at s'il n'existe pas
            if (!Schema::hasColumn('applications', 'status_updated_at')) {
                $table->timestamp('status_updated_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        // On ne supprime pas les colonnes pour éviter de perdre des données
    }
};