<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('medecin_id');
            $table->date('date_consultation');
            $table->text('motif')->nullable();
            $table->integer('tension_arterielle_systolique')->nullable();
            $table->integer('tension_arterielle_diastolique')->nullable();
            $table->decimal('poids', 5, 2)->nullable();
            $table->decimal('taille', 5, 2)->nullable();
            $table->decimal('imc', 4, 2)->nullable();
            $table->boolean('vision_floue')->default(false);
            $table->boolean('vision_double')->default(false);
            $table->boolean('douleur_oculaire')->default(false);
            $table->boolean('rougeur')->default(false);
            $table->boolean('photopsies')->default(false);
            $table->boolean('myodesopsies')->default(false);
            $table->boolean('baisse_acuite_visuelle')->default(false);
            $table->text('remarques_cliniques')->nullable();
            $table->enum('status', ['planifiee', 'en_cours', 'terminee', 'annulee'])->default('planifiee');
            $table->timestamps();

            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('medecin_id')->references('id')->on('users')->onDelete('restrict');
            $table->index(['patient_id', 'date_consultation']);
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('consultations');
    }
};