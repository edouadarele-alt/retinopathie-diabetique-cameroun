<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:medecin,ophtalmologue,technicien'],
            'phone' => ['nullable', 'string', 'max:20'],
            'specialite' => ['nullable', 'string', 'max:100'],
            'region' => ['required', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'specialite' => $request->specialite,
            'region' => $request->region,
            'pays' => 'Cameroun',
            'is_active' => true,
        ]);

        Auth::login($user);

        // Redirection basée sur le rôle
        if ($user->isMedecin() || $user->isOphtalmologue()) {
            return redirect()->route('doctor.dashboard');
        } elseif ($user->isTechnicien()) {
            return redirect()->route('technician.dashboard');
        }
        
        return redirect('/');
    }
}