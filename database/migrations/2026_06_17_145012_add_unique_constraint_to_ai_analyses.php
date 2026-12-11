<?php
// database/migrations/2026_01_29_000000_add_unique_constraint_to_ai_analyses.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('ai_analyses', function (Blueprint $table) {
            // Ajouter la colonne oeil si elle n'existe pas
            if (!Schema::hasColumn('ai_analyses', 'oeil')) {
                $table->enum('oeil', ['OD', 'OG'])->default('OD')->after('consultation_id');
            }
            
            // Ajouter une contrainte d'unicité pour éviter les doublons par consultation et œil
            $table->unique(['consultation_id', 'oeil'], 'unique_analysis_per_eye');
        });
    }

    public function down()
    {
        Schema::table('ai_analyses', function (Blueprint $table) {
            $table->dropUnique('unique_analysis_per_eye');
            $table->dropColumn('oeil');
        });
    }
};