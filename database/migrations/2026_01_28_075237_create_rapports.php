<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('rapports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('consultation_id')->nullable();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('medecin_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('analysis_id')->nullable();
            
            // Informations du rapport
            $table->string('titre', 255)->nullable();
            $table->string('type', 100)->default('Analyse');
            $table->text('contenu')->nullable();
            $table->text('resume_diagnostic')->nullable();
            $table->text('recommandations')->nullable();
            $table->text('plan_traitement')->nullable();
            
            // Résultats des analyses
            $table->string('grade_od', 5)->nullable();
            $table->string('grade_og', 5)->nullable();
            $table->float('confiance_od')->nullable();
            $table->float('confiance_og')->nullable();
            
            // Résumé des lésions
            $table->json('lesions_od')->nullable();
            $table->json('lesions_og')->nullable();
            
            // Urgence et suivi
            $table->enum('niveau_urgence', ['routine', 'surveillance', 'urgent', 'tres_urgent'])->default('routine');
            $table->date('prochaine_consultation_recommandee')->nullable();
            $table->boolean('referé_specialiste')->default(false);
            $table->string('specialiste_referent', 255)->nullable();
            $table->enum('statut', ['brouillon', 'finalise', 'valide', 'archive'])->default('brouillon');
            
            // PDF
            $table->string('chemin_rapport_pdf', 500)->nullable();
            
            $table->timestamps();
            $table->softDeletes(); // AJOUTE CETTE LIGNE

            $table->foreign('consultation_id')->references('id')->on('consultations')->onDelete('set null');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('medecin_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('analysis_id')->references('id')->on('ai_analyses')->onDelete('set null');
            
            $table->index('patient_id');
            $table->index('consultation_id');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rapports');
    }
};