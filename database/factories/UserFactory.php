<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'role' => $this->faker->randomElement(['admin', 'medecin', 'ophtalmologue', 'technicien']),
            'phone' => $this->faker->phoneNumber(),
            'specialite' => $this->faker->randomElement(['Ophtalmologie', 'Diabétologie', 'Médecine Générale', null]),
            'hopital' => $this->faker->company(),
            'ville' => $this->faker->city(),
            'region' => $this->faker->randomElement(['Centre', 'Littoral', 'Ouest', 'Nord', 'Sud', 'Est', 'Nord-Ouest', 'Sud-Ouest', 'Adamaoua', 'Extrême-Nord']),
            'pays' => 'Cameroun',
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'admin',
                'specialite' => null,
            ];
        });
    }

    public function medecin()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'medecin',
                'specialite' => $this->faker->randomElement(['Médecine Générale', 'Diabétologie']),
            ];
        });
    }

    public function ophtalmologue()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'ophtalmologue',
                'specialite' => 'Ophtalmologie',
            ];
        });
    }

    public function technicien()
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'technicien',
                'specialite' => null,
            ];
        });
    }

    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }
}