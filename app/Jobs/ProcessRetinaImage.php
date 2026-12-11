<?php

namespace App\Jobs;

use App\Models\EyeImage;
use App\Services\AIAnalysisService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessRetinaImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 300;
    public $backoff = [60, 120, 300];

    protected $eyeImage;

    public function __construct(EyeImage $eyeImage)
    {
        $this->eyeImage = $eyeImage->withoutRelations();
    }

    public function handle(AIAnalysisService $aiService)
    {
        try {
            Log::info('Début du traitement de l\'image: ' . $this->eyeImage->id);

            // Mettre à jour le statut
            $this->eyeImage->update(['status_analyse' => 'en_cours']);

            // Analyser l'image avec le service IA
            $analysis = $aiService->analyzeImage($this->eyeImage);

            Log::info('Analyse terminée pour l\'image: ' . $this->eyeImage->id, [
                'analysis_id' => $analysis->id,
                'grade' => $analysis->grade_retinopathie
            ]);

            // Notifier les utilisateurs concernés
            $this->notifyUsers($analysis);

        } catch (\Exception $e) {
            Log::error('Erreur lors du traitement de l\'image: ' . $this->eyeImage->id, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $this->eyeImage->update(['status_analyse' => 'echec']);
            
            throw $e;
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::critical('Job échoué pour l\'image: ' . $this->eyeImage->id, [
            'error' => $exception->getMessage()
        ]);

        $this->eyeImage->update(['status_analyse' => 'echec']);
    }

    private function notifyUsers($analysis)
    {
        // Notifier le médecin référent
        if ($analysis->consultation && $analysis->consultation->medecin) {
            // Créer une notification dans la base de données
            \App\Models\Notification::create([
                'user_id' => $analysis->consultation->medecin->id,
                'title' => 'Nouvelle analyse IA disponible',
                'message' => "L'analyse IA pour le patient {$analysis->consultation->patient->nom} {$analysis->consultation->patient->prenom} est terminée.",
                'type' => 'info',
                'related_type' => 'analysis',
                'related_id' => $analysis->id,
                'action_url' => route('doctor.validation.review', $analysis)
            ]);
        }

        // Notifier si grade sévère
        if (in_array($analysis->grade_retinopathie, ['R3', 'R4'])) {
            // Notifier les administrateurs
            $admins = \App\Models\User::where('role', 'admin')->get();
            
            foreach ($admins as $admin) {
                \App\Models\Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Cas urgent détecté',
                    'message' => "Un cas de rétinopathie {$analysis->grade_retinopathie} a été détecté.",
                    'type' => 'alert',
                    'related_type' => 'analysis',
                    'related_id' => $analysis->id,
                    'action_url' => route('admin.analyses.show', $analysis)
                ]);
            }
        }
    }
}