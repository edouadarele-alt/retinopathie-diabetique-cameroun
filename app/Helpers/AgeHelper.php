<?php

namespace App\Helpers;

use Carbon\Carbon;

class AgeHelper
{
    /**
     * Calcule l'âge à partir d'une date de naissance
     * Retourne un entier positif ou null
     */
    public static function calculate($birthDate)
    {
        if (!$birthDate) {
            return null;
        }

        try {
            $birth = Carbon::parse($birthDate);
            $now = Carbon::now();
            
            // Calculer l'âge
            $age = $now->diffInYears($birth);
            
            // S'assurer que l'âge n'est jamais négatif
            if ($age < 0) {
                $age = abs($age);
            }
            
            // Retourner un entier
            return (int) $age;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Formate l'âge pour l'affichage
     */
    public static function display($birthDate)
    {
        $age = self::calculate($birthDate);
        
        if ($age === null) {
            return '-';
        }
        
        return $age . ' ans';
    }
}