<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapports', function (Blueprint $table) {
            // Ajouter les clés étrangères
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
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) {}
            
            try {
                $table->dropForeign(['analysis_id']);
            } catch (\Exception $e) {}
        });
    }
};