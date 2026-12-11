<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PatientDataRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:M,F',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string|max:500',
            'ville' => 'nullable|string|max:100',
            'region' => 'required|string|max:100',
            'pays' => 'nullable|string|max:50',
            'numero_cni' => 'nullable|string|max:50|unique:patients,numero_cni,' . $this->route('patient'),
            'type_diabete' => 'required|in:Type 1,Type 2,Gestational,Autre',
            'date_diagnostic_diabete' => 'nullable|date|before_or_equal:today',
            'duree_diabete_annees' => 'nullable|integer|min:0|max:100',
            'hypertension' => 'boolean',
            'dyslipidemie' => 'boolean',
            'obesite' => 'boolean',
            'antecedents_familiaux' => 'boolean',
            'tabagisme' => 'boolean',
            'hba1c_dernier' => 'nullable|numeric|min:3|max:20',
            'date_derniere_hba1c' => 'nullable|date|before_or_equal:today'
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => 'Le nom est requis.',
            'prenom.required' => 'Le prénom est requis.',
            'date_naissance.required' => 'La date de naissance est requise.',
            'date_naissance.before' => 'La date de naissance doit être dans le passé.',
            'sexe.required' => 'Le sexe est requis.',
            'sexe.in' => 'Le sexe doit être M ou F.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'numero_cni.unique' => 'Ce numéro de CNI est déjà utilisé.',
            'type_diabete.required' => 'Le type de diabète est requis.',
            'date_diagnostic_diabete.before_or_equal' => 'La date de diagnostic ne peut pas être dans le futur.',
            'hba1c_dernier.min' => 'Le taux HbA1c doit être d\'au moins 3%.',
            'hba1c_dernier.max' => 'Le taux HbA1c ne peut pas dépasser 20%.'
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('date_diagnostic_diabete') && $this->has('date_naissance')) {
            $dateDiagnostic = \Carbon\Carbon::parse($this->date_diagnostic_diabete);
            $dateNaissance = \Carbon\Carbon::parse($this->date_naissance);
            
            $ageDiagnostic = $dateDiagnostic->diffInYears($dateNaissance);
            $this->merge(['duree_diabete_annees' => now()->diffInYears($dateDiagnostic)]);
        }
    }
}