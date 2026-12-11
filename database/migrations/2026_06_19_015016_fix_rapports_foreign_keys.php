<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            // Supprimer les clés étrangères existantes si elles existent
            try {
                $table->dropForeign(['consultation_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['patient_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['medecin_id']);
            } catch (\Exception $e) {}
            
            // Ajouter les clés étrangères avec les bonnes contraintes
            $table->foreign('consultation_id')
                ->references('id')
                ->on('consultations')
                ->onDelete('set null');
                
            $table->foreign('patient_id')
                ->references('id')
                ->on('patients')
                ->onDelete('cascade');
                
            $table->foreign('medecin_id')
                ->references('id')
                ->on('users')
                ->onDelete('restrict');
                
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
                
            $table->foreign('analysis_id')
                ->references('id')
                ->on('ai_analyses')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            try {
                $table->dropForeign(['consultation_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['patient_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['medecin_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['analysis_id']);
            } catch (\Exception $e) {}
        });
    }
};