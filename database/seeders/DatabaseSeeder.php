<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Patient;
use App\Models\Consultation;
use App\Models\EyeImage;
use App\Models\AiAnalysis;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Créer les utilisateurs
        $this->createUsers();
        
        // Créer les patients
        $this->createPatients();
        
        // Créer les consultations
        $this->createConsultations();
        
        // Créer les images et analyses
        $this->createImagesAndAnalyses();
    }

    private function createUsers()
    {
        // Administrateur principal
        User::factory()->create([
            'name' => 'Admin Principal',
            'email' => 'admin@lumieyes.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '+237 6XX XX XX XX',
            'hopital' => 'Hôpital Central de Yaoundé',
            'ville' => 'Yaoundé',
            'region' => 'Centre'
        ]);

        // Ophtalmologues
        $ophtalmologues = [
            [
                'name' => 'Dr. Jean Mbarga',
                'email' => 'ophtalmo1@lumieyes.com',
                'specialite' => 'Ophtalmologie',
                'hopital' => 'Hôpital Général de Douala',
                'ville' => 'Douala',
                'region' => 'Littoral'
            ],
            [
                'name' => 'Dr. Marie Ngo',
                'email' => 'ophtalmo2@lumieyes.com',
                'specialite' => 'Ophtalmologie',
                'hopital' => 'Hôpital Laquintinie',
                'ville' => 'Douala',
                'region' => 'Littoral'
            ]
        ];

        foreach ($ophtalmologues as $ophtalmo) {
            User::factory()->ophtalmologue()->create($ophtalmo);
        }

        // Médecins généralistes
        for ($i = 1; $i <= 5; $i++) {
            User::factory()->medecin()->create([
                'email' => "medecin{$i}@lumieyes.com",
                'region' => $this->faker->randomElement(['Centre', 'Littoral', 'Ouest'])
            ]);
        }

        // Techniciens
        for ($i = 1; $i <= 3; $i++) {
            User::factory()->technicien()->create([
                'email' => "technicien{$i}@lumieyes.com"
            ]);
        }

        // Utilisateurs inactifs (tests)
        User::factory()->inactive()->count(2)->create();
    }

    private function createPatients()
    {
        // Patients de différents types
        Patient::factory()->count(50)->create();

        // Patients avec diabète de type 1
        Patient::factory()->count(10)
            ->withDiabetesType('Type 1')
            ->create();

        // Patients avec hypertension
        Patient::factory()->count(15)
            ->withHypertension()
            ->create();

        // Patients avec longue durée de diabète
        Patient::factory()->count(8)
            ->withLongDiabetesDuration()
            ->create();
    }

    private function createConsultations()
    {
        $patients = Patient::all();
        $medecins = User::where('role', 'medecin')->orWhere('role', 'ophtalmologue')->get();

        foreach ($patients as $patient) {
            // Chaque patient a entre 1 et 5 consultations
            $numConsultations = rand(1, 5);

            for ($i = 0; $i < $numConsultations; $i++) {
                $date = $this->faker->dateTimeBetween('-2 years', 'now');

                Consultation::factory()->create([
                    'patient_id' => $patient->id,
                    'medecin_id' => $medecins->random()->id,
                    'date_consultation' => $date,
                    'status' => $this->faker->randomElement(['terminee', 'planifiee', 'annulee'])
                ]);
            }
        }
    }

    private function createImagesAndAnalyses()
    {
        $consultations = Consultation::where('status', 'terminee')->get();

        foreach ($consultations as $consultation) {
            // 1-3 images par consultation
            $numImages = rand(1, 3);

            for ($i = 0; $i < $numImages; $i++) {
                $eyeImage = EyeImage::factory()->create([
                    'consultation_id' => $consultation->id,
                    'patient_id' => $consultation->patient_id,
                    'oeil' => $this->faker->randomElement(['OD', 'OG', 'OU']),
                    'status_analyse' => 'terminee'
                ]);

                // Créer une analyse IA
                $this->createAiAnalysis($eyeImage);
            }
        }
    }

    private function createAiAnalysis(EyeImage $eyeImage)
    {
        $severities = ['R0', 'R1', 'R2', 'R3', 'R4'];
        $weights = [40, 25, 20, 10, 5]; // Probabilités pondérées
        
        $severity = $this->faker->randomElement($severities, $weights);
        $confidence = $this->faker->randomFloat(4, 0.75, 0.98);

        // Calculer les probabilités selon la sévérité
        $probabilities = $this->generateProbabilities($severity);

        AiAnalysis::factory()->create([
            'eye_image_id' => $eyeImage->id,
            'consultation_id' => $eyeImage->consultation_id,
            'grade_retinopathie' => $severity,
            'probabilite_normale' => $probabilities['R0'],
            'probabilite_legere' => $probabilities['R1'],
            'probabilite_moderee' => $probabilities['R2'],
            'probabilite_severe' => $probabilities['R3'],
            'probabilite_proliferante' => $probabilities['R4'],
            'confiance_prediction' => $confidence,
            'presence_microanevrismes' => $severity != 'R0',
            'presence_hemorragies' => in_array($severity, ['R2', 'R3', 'R4']),
            'presence_exsudats' => in_array($severity, ['R2', 'R3']),
            'presence_neovascularisation' => $severity == 'R4',
            'presence_macular_edema' => $this->faker->boolean(30),
            'temps_traitement_ms' => $this->faker->numberBetween(500, 3000),
            'model_version' => 'v2.1.0',
            'validation_medecin' => $this->faker->randomElement([null, 'confirme', 'corrige', 'rejete'])
        ]);
    }

    private function generateProbabilities($severity)
    {
        $probabilities = [
            'R0' => 0.0,
            'R1' => 0.0,
            'R2' => 0.0,
            'R3' => 0.0,
            'R4' => 0.0
        ];

        // Donner une probabilité élevée à la classe prédite
        $probabilities[$severity] = $this->faker->randomFloat(4, 0.6, 0.9);

        // Répartir le reste entre les autres classes
        $remaining = 1 - $probabilities[$severity];
        $otherClasses = array_keys($probabilities);
        unset($otherClasses[array_search($severity, $otherClasses)]);

        foreach ($otherClasses as $class) {
            $prob = $this->faker->randomFloat(4, 0, $remaining);
            $probabilities[$class] = $prob;
            $remaining -= $prob;
        }

        // Normaliser pour que la somme soit 1
        $sum = array_sum($probabilities);
        foreach ($probabilities as $key => $value) {
            $probabilities[$key] = round($value / $sum, 4);
        }

        return $probabilities;
    }
}