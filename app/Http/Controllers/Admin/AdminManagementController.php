<?php
// app/Http/Controllers/Admin/AdminManagementController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AdminManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Liste des administrateurs
     */
    public function index(Request $request)
    {
        $query = User::with('role')
            ->where(function($q) {
                $q->where('role', 'admin')
                  ->orWhereHas('role', function($r) {
                      $r->where('name', 'admin');
                  });
            });

        // Filtre de recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par statut
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $admins = $query->latest()->paginate(15);
        
        // Statistiques
        $stats = [
            'total' => User::where('role', 'admin')->count(),
            'active' => User::where('role', 'admin')->where('is_active', true)->count(),
            'inactive' => User::where('role', 'admin')->where('is_active', false)->count(),
        ];

        return view('admin.admins.index', compact('admins', 'stats'));
    }

    /**
     * Formulaire de création d'administrateur
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.admins.create', compact('roles'));
    }

    /**
     * Enregistrer un nouvel administrateur
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $role = Role::find($request->role_id);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'role_id' => $request->role_id,
            'phone' => $request->phone,
            'is_active' => $request->is_active ?? true,
            'email_verified_at' => now(),
        ]);

        // Journaliser l'action
        $this->logActivity('Création administrateur', "Création de l'administrateur {$user->name}");

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur créé avec succès.');
    }

    /**
     * Afficher les détails d'un administrateur
     */
    public function show($id)
    {
        $admin = User::with('role')
            ->where('role', 'admin')
            ->findOrFail($id);
            
        // Récupérer l'historique des actions
        $activities = $this->getAdminActivities($id);

        return view('admin.admins.show', compact('admin', 'activities'));
    }

    /**
     * Formulaire d'édition d'un administrateur
     */
    public function edit($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        
        // Empêcher la modification de son propre compte via cette interface
        if (auth()->id() === $admin->id) {
            return redirect()->route('profile.edit')
                ->with('info', 'Modifiez votre profil depuis vos informations personnelles.');
        }
        
        $roles = Role::all();
        return view('admin.admins.edit', compact('admin', 'roles'));
    }

    /**
     * Mettre à jour un administrateur
     */
    public function update(Request $request, $id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        
        // Empêcher la modification de son propre compte
        if (auth()->id() === $admin->id) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas modifier votre propre compte via cette interface.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $role = Role::find($request->role_id);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'phone' => $request->phone,
            'is_active' => $request->is_active ?? true,
        ]);

        // Mettre à jour le mot de passe si fourni
        if ($request->filled('password')) {
            $validator = Validator::make($request->all(), [
                'password' => 'required|string|min:8|confirmed',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $admin->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // Journaliser l'action
        $this->logActivity('Modification administrateur', "Modification de l'administrateur {$admin->name}");

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur mis à jour avec succès.');
    }

    /**
     * Supprimer un administrateur
     */
    public function destroy($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        
        // Empêcher la suppression de son propre compte
        if (auth()->id() === $admin->id) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Empêcher la suppression du dernier administrateur
        $adminCount = User::where('role', 'admin')->count();
        if ($adminCount <= 1) {
            return redirect()->back()->with('error', 'Impossible de supprimer le dernier administrateur.');
        }

        $adminName = $admin->name;
        $admin->delete();

        // Journaliser l'action
        $this->logActivity('Suppression administrateur', "Suppression de l'administrateur {$adminName}");

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur supprimé avec succès.');
    }

    /**
     * Activer/Désactiver un administrateur
     */
    public function toggleStatus($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        
        // Empêcher la désactivation de son propre compte
        if (auth()->id() === $admin->id) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        // Empêcher la désactivation du dernier administrateur actif
        $activeAdmins = User::where('role', 'admin')->where('is_active', true)->count();
        if ($admin->is_active && $activeAdmins <= 1) {
            return redirect()->back()->with('error', 'Impossible de désactiver le dernier administrateur actif.');
        }

        $admin->update([
            'is_active' => !$admin->is_active
        ]);

        $status = $admin->is_active ? 'activé' : 'désactivé';
        
        // Journaliser l'action
        $this->logActivity('Statut administrateur', "Administrateur {$admin->name} {$status}");

        return redirect()->back()->with('success', "Administrateur {$status} avec succès.");
    }

    /**
     * Journaliser les activités
     */
    private function logActivity($action, $description)
    {
        // Vous pouvez implémenter un système de logs
        // Par exemple, utiliser un modèle AuditLog
        try {
            \App\Models\AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Ignorer les erreurs de log
        }
    }

    /**
     * Récupérer les activités d'un administrateur
     */
    private function getAdminActivities($adminId)
    {
        try {
            return \App\Models\AuditLog::where('user_id', $adminId)
                ->latest()
                ->take(20)
                ->get();
        } catch (\Exception $e) {
            return collect();
        }
    }
}