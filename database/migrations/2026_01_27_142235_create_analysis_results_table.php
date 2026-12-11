<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analysis_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('image_id')->unique();
            $table->enum('severity_level', ['0', '1', '2', '3', '4'])->comment('0: No DR, 1: Mild, 2: Moderate, 3: Severe, 4: Proliferative');
            $table->decimal('confidence_score', 5, 4)->comment('0.0000 à 1.0000');
            $table->string('model_version', 50);
            $table->integer('processing_time_ms')->nullable();
            
            // Détails des lésions détectées
            $table->integer('microaneurysms_count')->default(0);
            $table->integer('hemorrhages_count')->default(0);
            $table->boolean('hard_exudates_present')->default(false);
            $table->boolean('soft_exudates_present')->default(false);
            $table->boolean('neovascularization_present')->default(false);
            $table->boolean('macular_edema')->default(false);
            
            // Zones affectées
            $table->boolean('posterior_pole_involved')->default(false);
            $table->boolean('mid_periphery_involved')->default(false);
            $table->boolean('far_periphery_involved')->default(false);
            $table->boolean('macular_involvement')->default(false);
            
            // Résultats détaillés en JSON
            $table->json('detailed_findings_json')->nullable();
            $table->string('heatmap_path', 500)->nullable();
            $table->string('segmentation_mask_path', 500)->nullable();
            
            // Validation médicale
            $table->unsignedBigInteger('validated_by_doctor')->nullable();
            $table->datetime('doctor_validation_date')->nullable();
            $table->text('doctor_notes')->nullable();
            $table->enum('doctor_severity_override', ['0', '1', '2', '3', '4'])->nullable();
            
            $table->timestamps();

            // Note: Dans votre SQL, il y a une référence à retina_images, mais nous avons eye_images
            // Je vais la commenter pour l'instant
            // $table->foreign('image_id')->references('id')->on('retina_images')->onDelete('cascade');
            
            $table->foreign('validated_by_doctor')->references('id')->on('users');
            $table->index('severity_level');
            $table->index('confidence_score');
            $table->index(['validated_by_doctor', 'doctor_validation_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('analysis_results');
    }
};