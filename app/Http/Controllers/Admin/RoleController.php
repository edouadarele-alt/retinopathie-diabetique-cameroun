<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $roles = Role::withCount('users')->get();
        $defaultRoles = Role::getDefaultRoles();
        return view('admin.roles.index', compact('roles', 'defaultRoles'));
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $allPermissions = $this->getAllPermissions();
        return view('admin.roles.edit', compact('role', 'allPermissions'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'array'
        ]);

        $role->update([
            'display_name' => $request->display_name,
            'description' => $request->description,
            'permissions' => $request->permissions ?? []
        ]);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Rôle mis à jour avec succès.');
    }

    private function getAllPermissions()
    {
        return [
            'view_patients' => 'Voir les patients',
            'create_patients' => 'Créer des patients',
            'edit_patients' => 'Modifier des patients',
            'delete_patients' => 'Supprimer des patients',
            'view_consultations' => 'Voir les consultations',
            'create_consultations' => 'Créer des consultations',
            'edit_consultations' => 'Modifier des consultations',
            'delete_consultations' => 'Supprimer des consultations',
            'view_analyses' => 'Voir les analyses',
            'create_analyses' => 'Créer des analyses',
            'edit_analyses' => 'Modifier des analyses',
            'delete_analyses' => 'Supprimer des analyses',
            'view_rapports' => 'Voir les rapports',
            'create_rapports' => 'Créer des rapports',
            'edit_rapports' => 'Modifier des rapports',
            'delete_rapports' => 'Supprimer des rapports',
            'manage_users' => 'Gérer les utilisateurs',
            'manage_roles' => 'Gérer les rôles',
        ];
    }
}