<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition()
    {
        $sexe = $this->faker->randomElement(['M', 'F']);
        $dateNaissance = $this->faker->dateTimeBetween('-80 years', '-18 years');
        $dateDiagnostic = $this->faker->dateTimeBetween($dateNaissance, 'now');
        $dureeDiabete = now()->diffInYears($dateDiagnostic);

        return [
            'code_patient' => 'PAT-' . strtoupper(Str::random(8)),
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName($sexe == 'M' ? 'male' : 'female'),
            'date_naissance' => $dateNaissance,
            'sexe' => $sexe,
            'telephone' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->safeEmail(),
            'adresse' => $this->faker->address(),
            'ville' => $this->faker->city(),
            'region' => $this->faker->randomElement(['Centre', 'Littoral', 'Ouest', 'Nord', 'Sud', 'Est', 'Nord-Ouest', 'Sud-Ouest', 'Adamaoua', 'Extrême-Nord']),
            'pays' => 'Cameroun',
            'numero_cni' => $this->faker->unique()->numerify('CNI##########'),
            'type_diabete' => $this->faker->randomElement(['Type 1', 'Type 2', 'Gestational', 'Autre']),
            'date_diagnostic_diabete' => $dateDiagnostic,
            'duree_diabete_annees' => $dureeDiabete,
            'hypertension' => $this->faker->boolean(40),
            'dyslipidemie' => $this->faker->boolean(30),
            'obesite' => $this->faker->boolean(25),
            'antecedents_familiaux' => $this->faker->boolean(60),
            'tabagisme' => $this->faker->boolean(20),
            'hba1c_dernier' => $this->faker->randomFloat(2, 5, 12),
            'date_derniere_hba1c' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'created_by' => User::factory(),
        ];
    }

    public function withDiabetesType($type)
    {
        return $this->state(function (array $attributes) use ($type) {
            return [
                'type_diabete' => $type,
            ];
        });
    }

    public function withHypertension()
    {
        return $this->state(function (array $attributes) {
            return [
                'hypertension' => true,
            ];
        });
    }

    public function withLongDiabetesDuration()
    {
        return $this->state(function (array $attributes) {
            $years = $this->faker->numberBetween(15, 40);
            return [
                'date_diagnostic_diabete' => now()->subYears($years),
                'duree_diabete_annees' => $years,
            ];
        });
    }
}