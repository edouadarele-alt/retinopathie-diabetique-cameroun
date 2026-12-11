<?php
// app/Http/Middleware/AdminMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Vérifier si l'utilisateur est un administrateur
        $user = Auth::user();
        
        // Vérifier via la colonne role
        if ($user->role === 'admin') {
            return $next($request);
        }
        
        // Vérifier via la relation role
        if ($user->role_id && $user->role && $user->role->name === 'admin') {
            return $next($request);
        }
        
        abort(403, 'Accès non autorisé - Vous devez être administrateur.');
    }
}