@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-5xl flex flex-col lg:flex-row rounded-3xl overflow-hidden shadow-xl">
        
        <!-- Left Side - Eye Image (comme login) -->
        <div class="lg:w-1/2 gradient-bg p-8 lg:p-10 relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-1/4 left-1/4 w-48 h-48 rounded-full bg-white"></div>
                <div class="absolute bottom-1/4 right-1/4 w-48 h-48 rounded-full bg-white"></div>
            </div>
            
            <div class="relative z-10 h-full flex flex-col justify-center items-center">
                <!-- Eye Image/Logo -->
                <div class="mb-8 text-center">
                    <div class="relative inline-block">
                        <!-- Main Eye Container -->
                        <div class="w-48 h-48 rounded-full bg-white/10 border-4 border-white/30 backdrop-blur-sm relative overflow-hidden">
                            <!-- Iris with Gradient -->
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <div class="w-32 h-32 rounded-full bg-gradient-to-br from-blue-400 via-blue-300 to-emerald-300 opacity-90 shadow-lg">
                                    <!-- Pupil -->
                                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-16 h-16 rounded-full bg-black shadow-inner">
                                        <!-- Pupil Reflection -->
                                        <div class="absolute top-3 left-3 w-4 h-4 rounded-full bg-white/40"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Eyelid Effect -->
                            <div class="absolute top-0 left-0 w-full h-1/4 bg-gradient-to-b from-white/20 to-transparent"></div>
                            
                            <!-- Eye Lashes -->
                            <div class="absolute -top-2 left-1/2 transform -translate-x-1/2 flex space-x-1">
                                <div class="w-1 h-4 bg-white/50 rounded-full"></div>
                                <div class="w-1 h-5 bg-white/50 rounded-full"></div>
                                <div class="w-1 h-6 bg-white/50 rounded-full"></div>
                                <div class="w-1 h-5 bg-white/50 rounded-full"></div>
                                <div class="w-1 h-4 bg-white/50 rounded-full"></div>
                            </div>
                            
                            <!-- Scan Animation -->
                            <div class="absolute inset-0 overflow-hidden">
                                <div class="absolute left-0 right-0 h-1 bg-emerald-400/60 animate-scan" 
                                     style="animation: scan 3s linear infinite;"></div>
                            </div>
                        </div>
                        
                        <!-- Brand Name -->
                        <div class="mt-6">
                            <h1 class="text-3xl font-bold text-white">
                                <span class="text-blue-200">Lumi</span><span class="text-emerald-200">Eyes</span>
                            </h1>
                            <p class="text-white/80 text-sm mt-2">Diagnostic IA Avancé</p>
                        </div>
                    </div>
                </div>
                
                <!-- Features -->
                <div class="grid grid-cols-2 gap-3 max-w-sm">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 text-center border border-white/20">
                        <svg class="w-6 h-6 text-white mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2a3 3 0 0 0-3 3c0 1.1.6 2 1.4 2.6L8 10.5l-1.4-2.1c.8-.6 1.4-1.5 1.4-2.6a3 3 0 1 0-5.4 2.6L4 12.5v6H2v2h18v-2h-2v-6l1.4-2.1c.8.6 1.4 1.5 1.4 2.6a3 3 0 1 0 5.4-2.6A3 3 0 0 0 24 5a3 3 0 0 0-6 0c0 1.1.6 2 1.4 2.6l-2.4 3.6-1.4-2.1c.8-.6 1.4-1.5 1.4-2.6a3 3 0 1 0-5.4 2.6L12 6.5V2Z"/>
                            <path d="M12 8.5 9.5 13h5L12 8.5ZM8 15v2h8v-2H8Z"/>
                        </svg>
                        <p class="font-medium text-white text-sm">Analyse Précise</p>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 text-center border border-white/20">
                        <svg class="w-6 h-6 text-white mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2ZM9 6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9V6Zm9 14H6V10h12v10Zm-6-3c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2Z"/>
                        </svg>
                        <p class="font-medium text-white text-sm">Sécurité Maximale</p>
                    </div>
                </div>
                
                <!-- Medical Tagline -->
                <div class="mt-8 text-center max-w-md">
                    <p class="text-white/90 italic">
                        "Technologie de pointe au service de la santé oculaire"
                    </p>
                    <div class="mt-4 flex items-center justify-center space-x-4 text-white/70 text-sm">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 text-emerald-300 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm-2 15h-2v-2h2v2Zm0-4h-2V7h2v6Z"/>
                            </svg>
                            <span>Certifié CE</span>
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 text-blue-300 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2Zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5Z"/>
                            </svg>
                            <span>Usage Médical</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Formulaire d'inscription -->
        <div class="lg:w-1/2 bg-white p-8 lg:p-10 overflow-y-auto max-h-screen">
            <!-- Form Header -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-medical-dark mb-2">Inscription Professionnelle</h2>
                <p class="text-medical-gray text-sm">Créez votre compte pour accéder à la plateforme</p>
            </div>

            <!-- Form -->
            <div class="max-w-sm mx-auto">
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm1 15h-2v-2h2v2Zm0-4h-2V7h2v6Z"/>
                        </svg>
                        <div>
                            <p class="text-red-700 font-medium mb-1">Veuillez corriger les erreurs :</p>
                            <ul class="text-sm text-red-600">
                                @foreach($errors->all() as $error)
                                <li class="flex items-center">
                                    <svg class="w-2 h-2 mr-2 fill-current" viewBox="0 0 8 8">
                                        <circle cx="4" cy="4" r="3"/>
                                    </svg>
                                    {{ $error }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif
                
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    
                    <!-- Nom complet -->
                    <div>
                        <label class="block text-sm font-medium text-medical-dark mb-2">
                            Nom complet
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="w-5 h-5 text-medical-gray group-focus-within:text-medical-blue" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4Zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4Z"/>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent outline-none transition group-hover:border-gray-300"
                                placeholder="Dr. Nom Prénom"
                            >
                            <button 
                                type="button"
                                onclick="toggleVisibility('name')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-medical-blue transition"
                                title="Afficher/Masquer"
                            >
                                <svg id="name-icon" class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Email professionnel -->
                    <div>
                        <label class="block text-sm font-medium text-medical-dark mb-2">
                            Email professionnel
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="w-5 h-5 text-medical-gray group-focus-within:text-medical-blue" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent outline-none transition group-hover:border-gray-300"
                                placeholder="prenom.nom@hopital.com"
                            >
                            <button 
                                type="button"
                                onclick="toggleVisibility('email')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-medical-blue transition"
                                title="Afficher/Masquer"
                            >
                                <svg id="email-icon" class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Fonction -->
                    <div>
                        <label class="block text-sm font-medium text-medical-dark mb-2">
                            Fonction
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="w-5 h-5 text-medical-gray group-focus-within:text-medical-blue" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20 6h-4V4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zM10 4h4v2h-4V4zm10 16H4v-4h4v2h2v-2h8v2h2v-2h4v4z"/>
                                </svg>
                            </div>
                            <select 
                                name="role"
                                required
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent outline-none transition appearance-none bg-white group-hover:border-gray-300"
                            >
                                <option value="">Sélectionnez votre fonction</option>
                                <option value="medecin" {{ old('role') == 'medecin' ? 'selected' : '' }}>Médecin généraliste</option>
                                <option value="ophtalmologue" {{ old('role') == 'ophtalmologue' ? 'selected' : '' }}>Ophtalmologue</option>
                                <option value="technicien" {{ old('role') == 'technicien' ? 'selected' : '' }}>Technicien médical</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-medical-gray" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M7 10l5 5 5-5z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Région -->
                    <div>
                        <label class="block text-sm font-medium text-medical-dark mb-2">
                            Région
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="w-5 h-5 text-medical-gray group-focus-within:text-medical-blue" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                </svg>
                            </div>
                            <select 
                                name="region"
                                required
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent outline-none transition appearance-none bg-white group-hover:border-gray-300"
                            >
                                <option value="">Sélectionnez votre région</option>
                                <option value="Centre" {{ old('region') == 'Centre' ? 'selected' : '' }}>Centre</option>
                                <option value="Littoral" {{ old('region') == 'Littoral' ? 'selected' : '' }}>Littoral</option>
                                <option value="Ouest" {{ old('region') == 'Ouest' ? 'selected' : '' }}>Ouest</option>
                                <option value="Nord" {{ old('region') == 'Nord' ? 'selected' : '' }}>Nord</option>
                                <option value="Sud" {{ old('region') == 'Sud' ? 'selected' : '' }}>Sud</option>
                                <option value="Est" {{ old('region') == 'Est' ? 'selected' : '' }}>Est</option>
                                <option value="Adamaoua" {{ old('region') == 'Adamaoua' ? 'selected' : '' }}>Adamaoua</option>
                                <option value="Extrême-Nord" {{ old('region') == 'Extrême-Nord' ? 'selected' : '' }}>Extrême-Nord</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-medical-gray" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M7 10l5 5 5-5z"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mot de passe (sans confirmation) -->
                    <div>
                        <label class="block text-sm font-medium text-medical-dark mb-2">
                            Mot de passe
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="w-5 h-5 text-medical-gray group-focus-within:text-medical-blue" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2ZM9 6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9V6Zm9 14H6V10h12v10Zm-6-3c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2Z"/>
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                id="password"
                                name="password"
                                required
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent outline-none transition group-hover:border-gray-300"
                                placeholder="••••••••"
                            >
                            <button 
                                type="button"
                                onclick="toggleVisibility('password')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-medical-blue transition"
                                title="Afficher/Masquer le mot de passe"
                            >
                                <svg id="password-icon" class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
                                </svg>
                            </button>
                        </div>
                        <p class="text-xs text-medical-gray mt-1">Minimum 8 caractères</p>
                    </div>
                    
                    <!-- Terms -->
                    <div class="flex items-start">
                        <input 
                            type="checkbox" 
                            id="terms"
                            name="terms"
                            required
                            class="mt-1 h-4 w-4 text-medical-blue rounded focus:ring-medical-blue border-gray-300"
                        >
                        <label for="terms" class="ml-3 text-sm text-medical-gray leading-tight cursor-pointer">
                            J'accepte les <a href="#" class="text-medical-blue hover:underline">conditions d'utilisation</a> et la <a href="#" class="text-medical-blue hover:underline">politique de confidentialité</a>
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-medium hover:opacity-90 transition duration-300 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                        Créer un compte
                    </button>
                    
                    <!-- Divider -->
                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-3 bg-white text-medical-gray">Déjà inscrit ?</span>
                        </div>
                    </div>
                    
                    <!-- Login Link -->
                    <div class="text-center">
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center w-full py-3 border border-medical-blue text-medical-blue rounded-lg hover:bg-medical-blue/5 transition duration-300">
                            <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/>
                            </svg>
                            Se connecter
                        </a>
                    </div>
                </form>
                
                <!-- Security Info -->
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-center space-x-4 text-xs text-medical-gray">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 text-medical-green mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                            </svg>
                            <span>Sécurité</span>
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 text-medical-blue mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5z"/>
                            </svg>
                            <span>Données cryptées</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-6 text-center text-medical-gray text-sm">
                <p>© {{ date('Y') }} LumiEyes. Plateforme médicale certifiée.</p>
            </div>
        </div>
        
    </div>
</div>

<script>
// Toggle visibility for any input field
function toggleVisibility(fieldId) {
    const field = document.getElementById(fieldId);
    const iconSvg = document.getElementById(fieldId + '-icon');
    
    if (!field || !iconSvg) return;
    
    if (field.type === 'password' || field.type === 'text') {
        const isPassword = field.type === 'password';
        field.type = isPassword ? 'text' : 'password';
        
        if (isPassword) {
            iconSvg.innerHTML = `
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
                <path d="M12 9c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3Z"/>
            `;
            iconSvg.classList.add('text-medical-blue');
            
            // Auto-hide after 5 seconds for password field only
            if (fieldId === 'password') {
                setTimeout(() => {
                    if (field && field.type === 'text') {
                        toggleVisibility(fieldId);
                    }
                }, 5000);
            }
        } else {
            iconSvg.innerHTML = `
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
            `;
            iconSvg.classList.remove('text-medical-blue');
        }
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    const fields = ['name', 'email', 'password'];
    
    fields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + '-icon');
        
        if (field && icon) {
            if (field.type === 'password') {
                icon.innerHTML = `<path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>`;
            }
            
            field.addEventListener('input', function() {
                if (this.value.length > 0) {
                    icon.classList.remove('text-gray-400');
                    icon.classList.add('text-medical-gray');
                } else {
                    icon.classList.remove('text-medical-gray');
                    icon.classList.add('text-gray-400');
                }
            });
        }
    });
    
    // Terms validation
    const form = document.querySelector('form');
    const terms = document.getElementById('terms');
    
    if (form && terms) {
        form.addEventListener('submit', function(e) {
            if (!terms.checked) {
                e.preventDefault();
                terms.parentElement.classList.add('ring-2', 'ring-red-500', 'rounded-lg', 'p-2', 'bg-red-50');
                setTimeout(() => {
                    terms.parentElement.classList.remove('ring-2', 'ring-red-500', 'rounded-lg', 'p-2', 'bg-red-50');
                }, 3000);
            }
        });
    }
});
</script>

<style>
/* Custom styles */
.gradient-bg {
    background: linear-gradient(135deg, #1A56DB 0%, #10B981 100%);
}

.text-medical-dark {
    color: #111827;
}

.text-medical-gray {
    color: #6B7280;
}

.text-medical-blue {
    color: #1A56DB;
}

.text-medical-green {
    color: #10B981;
}

/* Scan animation */
@keyframes scan {
    0% {
        top: 0%;
        opacity: 0;
    }
    10% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        top: 100%;
        opacity: 0;
    }
}

.animate-scan {
    animation: scan 3s linear infinite;
}

/* Input focus effects */
input:focus, select:focus {
    box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
}

.transition {
    transition: all 0.2s ease-in-out;
}

button[onclick^="toggleVisibility"] {
    cursor: pointer;
    background: transparent;
    border: none;
    outline: none;
}

button[onclick^="toggleVisibility"]:hover svg {
    transform: scale(1.1);
}

button[onclick^="toggleVisibility"] svg {
    transition: all 0.2s ease;
}

.group:hover input:not(:focus),
.group:hover select:not(:focus) {
    border-color: #9CA3AF;
}

.group:focus-within input,
.group:focus-within select {
    border-color: #1A56DB;
}

input[type="checkbox"]:checked {
    background-color: #1A56DB;
    border-color: #1A56DB;
}

select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236B7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    padding-right: 2.5rem;
}

.pl-10 {
    padding-left: 2.5rem;
}

.pr-10 {
    padding-right: 2.5rem;
}

@media (max-width: 768px) {
    .lg\:w-1\/2 {
        width: 100%;
    }
    
    .flex-col {
        flex-direction: column;
    }
}
</style>
@endsection