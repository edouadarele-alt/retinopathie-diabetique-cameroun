<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiAuth
{
    public function handle(Request $request, Closure $next, $role = null)
    {
        if (!auth()->guard('api')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié.'
            ], 401);
        }

        $user = auth()->guard('api')->user();

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Compte désactivé.'
            ], 403);
        }

        // Vérifier le rôle si spécifié
        if ($role && $user->role !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'Permission refusée.'
            ], 403);
        }

        return $next($request);
    }
}