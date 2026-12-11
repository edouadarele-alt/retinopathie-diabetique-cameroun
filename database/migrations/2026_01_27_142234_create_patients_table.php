<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code_patient', 50)->unique();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->date('date_naissance');
            $table->enum('sexe', ['M', 'F', 'Autre']);
            $table->string('telephone', 20);
            $table->string('email', 255)->nullable();
            $table->text('adresse')->nullable();
            $table->string('ville', 100)->nullable();
            $table->string('region', 100)->nullable();
            $table->string('pays', 50)->default('Cameroun');
            $table->string('numero_cni', 50)->nullable()->unique();
            
            // Informations médicales
            $table->enum('type_diabete', ['Type 1', 'Type 2', 'Gestationnel', 'Autre']);
            $table->date('date_diagnostic')->nullable();
            $table->integer('duree_diabete_annees')->nullable();
            $table->decimal('hba1c_dernier', 4, 2)->nullable();
            $table->date('date_hba1c')->nullable();
            
            // Facteurs de risque
            $table->boolean('hypertension')->default(false);
            $table->boolean('dyslipidemie')->default(false);
            $table->boolean('obesite')->default(false);
            $table->boolean('tabagisme')->default(false);
            $table->boolean('antecedents_familiaux')->default(false);
            
            // Informations supplémentaires
            $table->string('medecin_traitant', 255)->nullable();
            $table->string('telephone_medecin', 20)->nullable();
            $table->string('mutuelle', 100)->nullable();
            $table->string('numero_mutuelle', 100)->nullable();
            
            // Observations
            $table->text('observations')->nullable();
            $table->text('antecedents')->nullable();
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->index('code_patient');
            $table->index(['nom', 'prenom']);
            $table->index('telephone');
            $table->index('email');
            $table->index('type_diabete');
            $table->index('region');

            $table->enum('status', ['actif', 'inactif', 'suivi', 'urgent'])
                  ->default('actif')
                  ->after('observations');
        });
    }
    public function down()
    {
        Schema::dropIfExists('patients');
    }

    
};