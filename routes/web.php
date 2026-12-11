<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\Technician\DashboardController as TechnicianDashboardController;
use App\Http\Controllers\Admin\PythonAnalysisController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminManagementController;


// Routes d'authentification (pour les visiteurs non connectés)
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
    
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
});

// Routes protégées (nécessite une authentification)
Route::middleware(['auth'])->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    
    // Route racine qui redirige vers le dashboard approprié
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
    Route::redirect('/admin/reports', '/admin/rapports');

    // route profiles
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
     Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Route dashboard générale
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isMedecin() || $user->isOphtalmologue()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isTechnicien()) {
            return redirect()->route('technician.dashboard');
        }
        
        return redirect('/');
    })->name('dashboard');
    
    // Routes profile et settings
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    
    Route::get('/settings', function () {
        return view('paramettre.settings');
    })->name('settings');
    
    // Route new diagnostic
    Route::get('/new-diagnostic', function () {
        $patients = Patient::orderBy('nom')->get();
        return view('patient.analyse.new-diagnostic', compact('patients'));
    })->name('new-diagnostic');

    // Routes pour les notifications
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/add', [NotificationController::class, 'add'])->name('notifications.add');

    // ==================== ROUTES ADMIN ====================
    Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Statistiques
        Route::get('/statistics', [AdminDashboardController::class, 'statistics'])->name('statistics');
        
        // Analyses - Page principale de nouvelle analyse
        Route::get('/analyses', [PythonAnalysisController::class, 'index'])->name('analyses.index');
        
        // Voir une analyse spécifique
        Route::get('/analyses/{id}', [PythonAnalysisController::class, 'show'])->name('analyses.show');
        
        // Rapports
        Route::get('/rapports', [AdminDashboardController::class, 'reports'])->name('rapports');
        Route::get('/rapports/generate', [AdminDashboardController::class, 'generateReport'])->name('rapports.generate');
        
        // Gestion des utilisateurs
        Route::resource('users', UserManagementController::class);
        Route::post('users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
    });

    // ==================== ROUTES PATIENTS ====================
    Route::prefix('patients')->name('patients.')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('index');
        Route::get('/create', [PatientController::class, 'create'])->name('create');
        Route::post('/', [PatientController::class, 'store'])->name('store');
        Route::get('/{patient}', [PatientController::class, 'show'])->name('show');
        Route::get('/{patient}/edit', [PatientController::class, 'edit'])->name('edit');
        Route::put('/{patient}', [PatientController::class, 'update'])->name('update');
        Route::delete('/{patient}', [PatientController::class, 'destroy'])->name('destroy');
        Route::put('/{patient}/status', [PatientController::class, 'updateStatus'])->name('update-status');
        Route::get('/{patient}/historique-analyses', [PatientController::class, 'historiqueAnalyses'])->name('historique-analyses');
        
        // Route pour nouvelle analyse d'un patient spécifique
        Route::get('/{patient}/nouvelle-analyse', [PythonAnalysisController::class, 'create'])->name('nouvelle-analyse');
    });

    // ==================== ROUTES ANALYSE IA ====================
    Route::prefix('eye-analysis')->name('eye-analysis.')->group(function () {
        // Traitement de l'analyse (upload d'image)
        Route::post('/store', [PythonAnalysisController::class, 'store'])->name('store');
        
        // Voir les résultats d'une analyse
        Route::get('/show/{id}', [PythonAnalysisController::class, 'show'])->name('show');
        
        // Analyser depuis une URL
        Route::post('/analyze-from-url', [PythonAnalysisController::class, 'analyzeFromUrl'])->name('analyze-from-url');
    });
    
    // Route pour récupérer un patient en AJAX
    Route::get('/api/patients/{id}', [PythonAnalysisController::class, 'getPatient'])->name('api.patients.get');

    // ==================== ROUTES MÉDECIN ====================
    Route::prefix('doctor')->name('doctor.')->middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
    });

    // ==================== ROUTES TECHNICIEN ====================
    Route::prefix('technician')->name('technician.')->group(function () {
        Route::get('/dashboard', [TechnicianDashboardController::class, 'index'])->name('dashboard');
        Route::get('/images/upload', function() {
            return view('technician.upload');
        })->name('images.upload');
        Route::post('/images/upload', [TechnicianDashboardController::class, 'processUpload']);
        Route::get('/images/pending', function() {
            return view('technician.pending');
        })->name('images.pending');
        Route::get('/images/processed', function() {
            return view('technician.processed');
        })->name('images.processed');
    });

    // ==================== ROUTES PATIENT ====================
    Route::prefix('patient')->name('patient.')->group(function () {
        Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
        Route::get('/results/{analysis}', [PatientDashboardController::class, 'showResult'])->name('results.show');
        Route::get('/profile', [PatientDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [PatientDashboardController::class, 'updateProfile'])->name('profile.update');
    });

    // ==================== ROUTES SPÉCIFIQUES ====================
    
    // Route pour les cas urgents
    Route::get('/urgent-cases', function() {
        $urgentCases = \App\Models\AiAnalysis::whereIn('grade_retinopathie', ['R3', 'R4'])
            ->whereNull('validation_medecin')
            ->with(['eyeImage.patient'])
            ->latest()
            ->get();
        return view('diagnostics.urgent', compact('urgentCases'));
    })->name('urgent-cases');

    // Route pour analyses récentes
    Route::get('/analyses/recent', function() {
        $analyses = \App\Models\AiAnalysis::with(['eyeImage.patient'])
            ->latest()
            ->paginate(20);
        return view('diagnostics.recent', compact('analyses'));
    })->name('analyses.recent');

    // AJOUTER CETTE LIGNE - Sauvegarde dans les rapports
    Route::post('/save-rapport', [PythonAnalysisController::class, 'saveToRapport'])->name('save-rapport');

     // Route pour afficher les résultats (pointe vers resultat.blade.php)
    Route::get('/eye-analysis/results/{id}', [PythonAnalysisController::class, 'show'])->name('eye-analysis.results');


    Route::prefix('rapports')->name('rapports.')->middleware(['auth'])->group(function () {
    
    Route::get('/', [RapportController::class, 'index'])->name('index');           // LISTE COMPLÈTE → index.blade.php
    Route::get('/create/{patientId?}', [RapportController::class, 'create'])->name('create');
    Route::post('/store', [RapportController::class, 'store'])->name('store');
    Route::post('/save-from-analysis', [RapportController::class, 'saveFromAnalysis'])->name('saveFromAnalysis');
    Route::get('/export', [RapportController::class, 'exportAll'])->name('export');

    // 2. Les routes dynamiques avec {id}
    Route::get('/{id}', [RapportController::class, 'show'])->name('show');         // VOIR LE RAPPORT → rapports.blade.php
    Route::get('/{id}/edit', [RapportController::class, 'edit'])->name('edit');     // FORMULAIRE DE MODIFICATION → show.blade.php
    Route::put('/{id}', [RapportController::class, 'update'])->name('update');      // ACTION D'ENREGISTRER LA MODIFICATION
    Route::delete('/{id}', [RapportController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/print', [RapportController::class, 'print'])->name('print');
    Route::get('/{id}/download', [RapportController::class, 'download'])->name('download');
});
Route::post('/save-rapport', [RapportController::class, 'saveFromAnalysis'])->name('save-rapport');

//Routes d'administration
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Gestion des administrateurs
    Route::resource('admins', AdminManagementController::class);
    Route::post('admins/{id}/toggle-status', [AdminManagementController::class, 'toggleStatus'])->name('admins.toggle-status');
    // AJOUTER CETTE ROUTE POUR LA SUPPRESSION
    Route::delete('/analyses/{id}', [DashboardController::class, 'deleteAnalysis'])->name('analyses.destroy');
    });

    // Pour supprimer l'avatar (optionnel)
Route::post('/profile/remove-avatar', [ProfileController::class, 'removeAvatar'])
    ->name('profile.remove-avatar')
    ->middleware('auth');
});