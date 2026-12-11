<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Carbon\Carbon;

class SettingsController extends Controller
{
    /**
     * Afficher la page des paramètres
     */
    public function index()
    {
        return view('settings');
    }

    /**
     * Afficher la page de profil utilisateur
     */
    public function showProfile()
    {
        return view('profile');
    }

    /**
     * Mettre à jour le profil utilisateur depuis la page profil
     */
    public function updateProfilePage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:100',
            'hopital' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
        ]);

        $user = auth()->user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'specialite' => $request->specialite,
            'hopital' => $request->hopital,
            'ville' => $request->ville,
            'region' => $request->region,
        ]);

        return redirect()->route('profile')
            ->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Mettre à jour le profil utilisateur
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:100',
            'hopital' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
        ]);

        $user = auth()->user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'specialite' => $request->specialite,
            'hopital' => $request->hopital,
            'ville' => $request->ville,
            'region' => $request->region,
        ]);

        return redirect()->route('profile')
            ->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = auth()->user();

        // Vérifier le mot de passe actuel
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Le mot de passe actuel est incorrect.');
        }

        // Mettre à jour le mot de passe
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('settings')
            ->with('success', 'Mot de passe mis à jour avec succès.');
    }

    /**
     * Mettre à jour les préférences de notifications
     */
    public function updateNotifications(Request $request)
    {
        $preferences = [
            'email_new_analysis' => $request->has('email_new_analysis'),
            'email_validation_required' => $request->has('email_validation_required'),
            'email_urgent_cases' => $request->has('email_urgent_cases'),
            'email_reports' => $request->has('email_reports'),
            'push_urgent' => $request->has('push_urgent'),
            'push_all' => $request->has('push_all'),
            'notification_start' => $request->notification_start,
            'notification_end' => $request->notification_end,
        ];

        $user = auth()->user();
        $user->update([
            'notification_preferences' => json_encode($preferences),
        ]);

        return redirect()->route('settings')
            ->with('success', 'Préférences de notification mises à jour.');
    }
    /**
     * Mettre à jour la configuration IA
     */
    public function updateAI(Request $request)
    {
        $request->validate([
            'confidence_threshold' => 'required|integer|min:50|max:95',
            'ai_provider' => 'required|in:local,huggingface,google',
        ]);

        $aiConfig = [
            'confidence_threshold' => $request->confidence_threshold,
            'auto_validate_r0' => $request->has('auto_validate_r0'),
            'auto_flag_urgent' => $request->has('auto_flag_urgent'),
            'ai_provider' => $request->ai_provider,
            'generate_heatmaps' => $request->has('generate_heatmaps'),
            'detailed_analysis' => $request->has('detailed_analysis'),
        ];

        $user = auth()->user();
        $user->update([
            'ai_preferences' => json_encode($aiConfig),
        ]);

        return redirect()->route('settings')
            ->with('success', 'Configuration IA mise à jour.');
    }

    /**
     * Mettre à jour les paramètres de langue
     */
    public function updateLanguage(Request $request)
    {
        $request->validate([
            'language' => 'required|in:fr,en',
            'timezone' => 'required|string',
        ]);

        $user = auth()->user();
        $user->update([
            'language' => $request->language,
            'timezone' => $request->timezone,
        ]);

        // Mettre à jour la session locale
        session(['locale' => $request->language]);
        app()->setLocale($request->language);

        return redirect()->route('settings')
            ->with('success', 'Paramètres de langue mis à jour.');
    }

    /**
     * Exporter les données utilisateur
     */
    public function exportData()
    {
        $user = auth()->user();
        
        // Collecter toutes les données de l'utilisateur
        $userData = [
            'user_info' => $user->toArray(),
            'consultations' => $user->consultations ?? collect(),
            'analyses' => $user->aiAnalyses ?? collect(),
            'export_date' => now()->toISOString(),
        ];

        // Créer le fichier JSON
        $filename = 'export_donnees_' . $user->id . '_' . now()->format('Y-m-d_H-i-s') . '.json';
        $content = json_encode($userData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return response($content)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Afficher la page de confirmation de suppression de compte
     */
    public function showDeleteAccount()
    {
        return view('settings.delete-account');
    }

    /**
     * Supprimer le compte utilisateur
     */
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required',
            'confirmation' => 'required|in:SUPPRIMER',
        ]);

        $user = auth()->user();

        // Vérifier le mot de passe
        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Mot de passe incorrect.');
        }

        // Déconnecter l'utilisateur
        Auth::logout();

        // Désactiver le compte (plutôt que de le supprimer complètement)
        $user->update([
            'is_active' => false,
            'deleted_at' => now(),
            'email' => $user->email . '_deleted_' . now()->timestamp,
        ]);

        // Rediriger vers la page d'accueil
        return redirect()->route('home')
            ->with('success', 'Votre compte a été supprimé avec succès.');
    }
}