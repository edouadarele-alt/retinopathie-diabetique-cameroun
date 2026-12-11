<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            // Colonnes pour les analyses
            $table->unsignedBigInteger('user_id')->nullable()->after('medecin_id');
            $table->unsignedBigInteger('analysis_id')->nullable()->after('user_id');
            $table->string('titre', 255)->nullable()->after('analysis_id');
            $table->string('type', 100)->default('Analyse')->after('titre');
            $table->text('contenu')->nullable()->after('type');
            
            // Grades par œil
            $table->string('grade_od', 5)->nullable()->after('contenu');
            $table->string('grade_og', 5)->nullable()->after('grade_od');
            $table->float('confiance_od')->nullable()->after('grade_og');
            $table->float('confiance_og')->nullable()->after('confiance_od');
            
            // Lésions en JSON
            $table->json('lesions_od')->nullable()->after('confiance_og');
            $table->json('lesions_og')->nullable()->after('lesions_od');
            
            // Statut
            $table->enum('statut', ['brouillon', 'finalise', 'valide', 'archive'])->default('brouillon')->after('specialiste_referent');
            
            // Soft delete
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            $columns = [
                'user_id', 'analysis_id', 'titre', 'type', 'contenu',
                'grade_od', 'grade_og', 'confiance_od', 'confiance_og',
                'lesions_od', 'lesions_og', 'statut', 'deleted_at'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('rapports', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};