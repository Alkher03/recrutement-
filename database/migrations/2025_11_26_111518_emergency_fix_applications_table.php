<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vérifie d'abord si les colonnes existent
        if (!Schema::hasColumn('applications', 'token')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->string('token')->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('applications', 'status_updated_at')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->timestamp('status_updated_at')->nullable()->after('status');
            });
        }

        // Rend le token unique
        Schema::table('applications', function (Blueprint $table) {
            $table->string('token')->unique()->change();
        });
    }

    public function down(): void
    {
        // Ne rien faire pour l'instant
    }
};