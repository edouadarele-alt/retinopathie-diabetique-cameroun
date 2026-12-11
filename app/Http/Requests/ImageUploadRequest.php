<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImageUploadRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'image' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png',
                'max:10240', // 10MB max
                'dimensions:min_width=512,min_height=512,max_width=4096,max_height=4096'
            ],
            'consultation_id' => 'required|exists:consultations,id',
            'patient_id' => 'required|exists:patients,id',
            'oeil' => 'required|in:OD,OG,OU',
            'appareil_capture' => 'nullable|string|max:100',
            'date_capture' => 'nullable|date'
        ];
    }

    public function messages()
    {
        return [
            'image.required' => 'Veuillez sélectionner une image.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format JPEG, JPG ou PNG.',
            'image.max' => 'L\'image ne doit pas dépasser 10MB.',
            'image.dimensions' => 'L\'image doit avoir une résolution entre 512x512 et 4096x4096 pixels.',
            'consultation_id.required' => 'La consultation est requise.',
            'consultation_id.exists' => 'La consultation sélectionnée n\'existe pas.',
            'patient_id.required' => 'Le patient est requis.',
            'patient_id.exists' => 'Le patient sélectionné n\'existe pas.',
            'oeil.required' => 'Veuillez spécifier l\'œil concerné.',
            'oeil.in' => 'L\'œil doit être OD (droit), OG (gauche) ou OU (les deux).'
        ];
    }
}