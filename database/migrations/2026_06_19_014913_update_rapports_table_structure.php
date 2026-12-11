<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ajouter les colonnes manquantes
        Schema::table('rapports', function (Blueprint $table) {
            // Colonnes déjà existantes
            // id, consultation_id, patient_id, medecin_id, resume_diagnostic, 
            // recommandations, plan_traitement, niveau_urgence, 
            // prochaine_consultation_recommandee, referé_specialiste, 
            // specialiste_referent, chemin_rapport_pdf, created_at, updated_at
            
            // Ajouter les colonnes manquantes
            if (!Schema::hasColumn('rapports', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('medecin_id');
            }
            
            if (!Schema::hasColumn('rapports', 'analysis_id')) {
                $table->unsignedBigInteger('analysis_id')->nullable()->after('user_id');
            }
            
            if (!Schema::hasColumn('rapports', 'titre')) {
                $table->string('titre', 255)->nullable()->after('analysis_id');
            }
            
            if (!Schema::hasColumn('rapports', 'type')) {
                $table->string('type', 100)->default('Analyse')->after('titre');
            }
            
            if (!Schema::hasColumn('rapports', 'contenu')) {
                $table->text('contenu')->nullable()->after('type');
            }
            
            if (!Schema::hasColumn('rapports', 'grade_od')) {
                $table->string('grade_od', 5)->nullable()->after('contenu');
            }
            
            if (!Schema::hasColumn('rapports', 'grade_og')) {
                $table->string('grade_og', 5)->nullable()->after('grade_od');
            }
            
            if (!Schema::hasColumn('rapports', 'confiance_od')) {
                $table->float('confiance_od')->nullable()->after('grade_og');
            }
            
            if (!Schema::hasColumn('rapports', 'confiance_og')) {
                $table->float('confiance_og')->nullable()->after('confiance_od');
            }
            
            if (!Schema::hasColumn('rapports', 'lesions_od')) {
                $table->json('lesions_od')->nullable()->after('confiance_og');
            }
            
            if (!Schema::hasColumn('rapports', 'lesions_og')) {
                $table->json('lesions_og')->nullable()->after('lesions_od');
            }
            
            if (!Schema::hasColumn('rapports', 'statut')) {
                $table->enum('statut', ['brouillon', 'finalise', 'valide', 'archive'])->default('brouillon')->after('specialiste_referent');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            $columns = ['user_id', 'analysis_id', 'titre', 'type', 'contenu', 
                        'grade_od', 'grade_og', 'confiance_od', 'confiance_og', 
                        'lesions_od', 'lesions_og', 'statut'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('rapports', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};