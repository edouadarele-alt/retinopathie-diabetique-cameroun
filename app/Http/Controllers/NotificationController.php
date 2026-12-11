<?php
// app/Http/Controllers/NotificationController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAllRead(Request $request)
    {
        // Marquer toutes les notifications comme lues
        // À implémenter selon votre système de notifications
        
        return response()->json(['success' => true]);
    }

    public function index()
    {
        // Récupérer les notifications de l'utilisateur
        $notifications = session('notifications', []);
        
        return response()->json([
            'notifications' => $notifications,
            'count' => count(array_filter($notifications, fn($n) => !$n['read']))
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'type' => 'nullable|string'
        ]);

        // Ajouter la notification en session (pour l'exemple)
        $notifications = session('notifications', []);
        
        array_unshift($notifications, [
            'message' => $validated['message'],
            'type' => $validated['type'] ?? 'info',
            'time' => 'À l\'instant',
            'read' => false,
            'icon' => $this->getIconForType($validated['type'] ?? 'info')
        ]);

        session(['notifications' => $notifications]);
        
        return response()->json([
            'success' => true,
            'count' => count(array_filter($notifications, fn($n) => !$n['read']))
        ]);
    }

    private function getIconForType($type)
    {
        $icons = [
            'urgent' => 'exclamation-triangle',
            'doctor' => 'user-md',
            'report' => 'file-alt',
            'patient' => 'user-injured',
            'analysis' => 'clipboard-list',
            'success' => 'check-circle',
            'warning' => 'exclamation-circle',
            'info' => 'info-circle'
        ];
        
        return $icons[$type] ?? 'bell';
    }
}