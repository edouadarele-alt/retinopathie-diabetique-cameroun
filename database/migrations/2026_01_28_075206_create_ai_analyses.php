<?php
// database/migrations/2026_01_28_075206_create_ai_analyses.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ai_analyses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('eye_image_id');
            $table->unsignedBigInteger('consultation_id')->nullable(); // Rendre nullable pour compatibilité
            $table->enum('oeil', ['OD', 'OG'])->default('OD'); // AJOUT: identifier l'œil
            $table->enum('grade_retinopathie', ['R0', 'R1', 'R2', 'R3', 'R4'])->comment('R0:Normal, R1:Légère, R2:Modérée, R3:Sévère, R4:Proliférante');
            $table->decimal('probabilite_normale', 5, 4)->default(0.0000);
            $table->decimal('probabilite_legere', 5, 4)->default(0.0000);
            $table->decimal('probabilite_moderee', 5, 4)->default(0.0000);
            $table->decimal('probabilite_severe', 5, 4)->default(0.0000);
            $table->decimal('probabilite_proliferante', 5, 4)->default(0.0000);
            $table->decimal('confiance_prediction', 5, 4);
            $table->boolean('presence_microanevrismes')->default(false);
            $table->boolean('presence_hemorragies')->default(false);
            $table->boolean('presence_exsudats')->default(false);
            $table->boolean('presence_neovascularisation')->default(false);
            $table->boolean('presence_macular_edema')->default(false);
            $table->json('localisation_lesions')->nullable();
            $table->integer('temps_traitement_ms')->nullable();
            $table->string('model_version', 50)->nullable();
            $table->unsignedBigInteger('valide_par_medecin')->nullable();
            $table->enum('validation_medecin', ['confirme', 'corrige', 'rejete'])->nullable();
            $table->enum('grade_corrige', ['R0', 'R1', 'R2', 'R3', 'R4'])->nullable();
            $table->text('commentaire_medecin')->nullable();
            $table->timestamp('date_validation')->nullable();
            $table->timestamps();

            $table->foreign('eye_image_id')->references('id')->on('eye_images')->onDelete('cascade');
            $table->foreign('consultation_id')->references('id')->on('consultations')->onDelete('set null');
            $table->foreign('valide_par_medecin')->references('id')->on('users')->onDelete('set null');
            
            // Index pour éviter les doublons
            $table->index('eye_image_id');
            $table->index('consultation_id');
            $table->index('grade_retinopathie');
            $table->index('validation_medecin');
            $table->unique(['consultation_id', 'oeil']); // AJOUT: empêcher deux analyses pour le même œil
        });
    }

    public function down()
    {
        Schema::dropIfExists('ai_analyses');
    }
};