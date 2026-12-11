<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('eye_images', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('consultation_id')->nullable()->constrained('consultations'); // CHANGÉ: ajout de ->nullable()
            $table->unsignedBigInteger('patient_id');
            $table->enum('oeil', ['OD', 'OG', 'OU'])->comment('Droit, Gauche, Les deux');
            $table->string('chemin_fichier', 500);
            $table->string('nom_fichier_original', 255)->nullable();
            $table->integer('taille_fichier')->nullable();
            $table->string('type_mime', 50)->nullable();
            $table->integer('resolution_largeur')->nullable();
            $table->integer('resolution_hauteur')->nullable();
            $table->string('appareil_capture', 100)->nullable();
            $table->timestamp('date_capture')->useCurrent();
            $table->enum('qualite_image', ['excellente', 'bonne', 'moyenne', 'mauvaise'])->default('bonne');
            $table->enum('status_analyse', ['en_attente', 'en_cours', 'terminee', 'echec'])->default('en_attente');
            $table->text('observations')->nullable(); // AJOUTÉ: champ observations
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // CHANGÉ: onDelete('set null') au lieu de 'cascade' pour consultation_id
            $table->foreign('consultation_id')
                  ->references('id')
                  ->on('consultations')
                  ->onDelete('set null'); // CHANGÉ ICI
                  
            $table->foreign('patient_id')
                  ->references('id')
                  ->on('patients')
                  ->onDelete('cascade');
                  
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
                  
            $table->index('consultation_id');
            $table->index('patient_id');
            $table->index('status_analyse');
            $table->index('created_at'); // AJOUTÉ: index pour les recherches par date
        });
    }

    public function down()
    {
        Schema::dropIfExists('eye_images');
    }
};