<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            // Ajoute la colonne token APRÈS id
            $table->string('token')->unique()->nullable()->after('id');
            
            // Ajoute la colonne status_updated_at APRÈS status  
            $table->timestamp('status_updated_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn(['token', 'status_updated_at']);
        });
    }
};