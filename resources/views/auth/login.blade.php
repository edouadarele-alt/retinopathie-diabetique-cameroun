@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-5xl flex flex-col lg:flex-row rounded-3xl overflow-hidden shadow-xl">
        
        <!-- Left Side - Eye Image -->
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
                        <!-- SVG Icon: Microscope -->
                        <svg class="w-6 h-6 text-white mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2a3 3 0 0 0-3 3c0 1.1.6 2 1.4 2.6L8 10.5l-1.4-2.1c.8-.6 1.4-1.5 1.4-2.6a3 3 0 1 0-5.4 2.6L4 12.5v6H2v2h18v-2h-2v-6l1.4-2.1c.8.6 1.4 1.5 1.4 2.6a3 3 0 1 0 5.4-2.6A3 3 0 0 0 24 5a3 3 0 0 0-6 0c0 1.1.6 2 1.4 2.6l-2.4 3.6-1.4-2.1c.8-.6 1.4-1.5 1.4-2.6a3 3 0 1 0-5.4 2.6L12 6.5V2Z"/>
                            <path d="M12 8.5 9.5 13h5L12 8.5ZM8 15v2h8v-2H8Z"/>
                        </svg>
                        <p class="font-medium text-white text-sm">Analyse Précise</p>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 text-center border border-white/20">
                        <!-- SVG Icon: Lock -->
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
                            <svg class="w-4 h-4 text-emerald-300 mr-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm-2 15h-2v-2h2v2Zm0-4h-2V7h2v6Z"/>
                            </svg>
                            <span>Certifié CE</span>
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 text-blue-300 mr-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2Zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5Z"/>
                            </svg>
                            <span>Usage Médical</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Form -->
        <div class="lg:w-1/2 bg-white p-8 lg:p-10">
            <!-- Form Header -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-medical-dark mb-2">Connexion Professionnelle</h2>
                <p class="text-medical-gray text-sm">Accès réservé au personnel médical autorisé</p>
            </div>

            <!-- Form -->
            <div class="max-w-sm mx-auto">
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2Zm1 15h-2v-2h2v2Zm0-4h-2V7h2v6Z"/>
                        </svg>
                        <p class="text-red-700 text-sm">{{ $errors->first() }}</p>
                    </div>
                </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    
                    <!-- Username with Toggle Visibility -->
                    <div>
                        <label class="block text-sm font-medium text-medical-dark mb-2">
                            Email
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="w-5 h-5 text-medical-gray group-focus-within:text-medical-blue" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4Zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4Z"/>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                id="username"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent outline-none transition group-hover:border-gray-300"
                                placeholder="identifiant@hopital.com"
                            >
                            <!-- Toggle visibility icon for username -->
                            <button 
                                type="button"
                                onclick="toggleVisibility('username')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-medical-blue transition"
                                title="Afficher/Masquer l'identifiant"
                            >
                                <svg id="username-icon" class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3Z"/>
                                    <path d="M12 9c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3Z" class="eye-pupil"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Password with Toggle Visibility -->
                    <div>
                        <label class="block text-sm font-medium text-medical-dark mb-2">
                            Mot de passe
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                <svg class="w-5 h-5 text-medical-gray group-focus-within:text-medical-blue" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2ZM9 6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9V6Zm9 14H6V10h12v10Zm-6-3c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2Z"/>
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent outline-none transition group-hover:border-gray-300"
                                placeholder="••••••••"
                            >
                            <!-- Toggle visibility icon for password -->
                            <button 
                                type="button"
                                onclick="toggleVisibility('password')"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center hover:text-medical-blue transition"
                                title="Afficher/Masquer le mot de passe"
                            >
                                <svg id="password-icon" class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            id="remember"
                            name="remember"
                            class="h-4 w-4 text-medical-blue rounded focus:ring-medical-blue border-gray-300"
                        >
                        <label for="remember" class="ml-2 text-sm text-medical-gray cursor-pointer">
                            Maintenir la connexion
                        </label>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="w-full gradient-bg text-white py-3 rounded-lg font-medium hover:opacity-90 transition duration-300 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/>
                        </svg>
                        Se connecter
                    </button>
                    
                    <!-- Forgot Password -->
                    <div class="text-center pt-2">
                        <a href="{{ route('password.request') }}" class="text-sm text-medical-blue hover:text-medical-light hover:underline transition">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5z"/>
                            </svg>
                            Mot de passe oublié ?
                        </a>
                    </div>
                    
                    <!-- Divider -->
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-3 bg-white text-medical-gray">Première visite ?</span>
                        </div>
                    </div>
                    
                    <!-- Register Link -->
                    <div class="text-center">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center w-full py-3 border border-medical-blue text-medical-blue rounded-lg hover:bg-medical-blue/5 transition duration-300">
                            <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            Créer un compte
                        </a>
                    </div>
                </form>
                
                <!-- Security Info -->
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <div class="flex items-center justify-center space-x-4 text-xs text-medical-gray">
                        <span class="flex items-center">
                            <svg class="w-4 h-4 text-medical-green mr-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                            </svg>
                            <span>Sécurité</span>
                        </span>
                        <span class="flex items-center">
                            <svg class="w-4 h-4 text-medical-blue mr-1" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5z"/>
                            </svg>
                            <span>Données cryptées</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-medical-gray text-sm">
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
    
    if (field.type === 'password' || field.type === 'text') {
        // Toggle between text and password
        const isPassword = field.type === 'password';
        field.type = isPassword ? 'text' : 'password';
        
        // Update SVG icon
        if (isPassword) {
            // Show open eye icon (visible)
            iconSvg.innerHTML = `
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
                <path d="M12 9c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3Z"/>
            `;
            iconSvg.classList.add('text-medical-blue');
            
            // Auto-hide after 5 seconds for password field only
            if (fieldId === 'password') {
                setTimeout(() => {
                    if (field.type === 'text') {
                        toggleVisibility(fieldId);
                    }
                }, 5000);
            }
        } else {
            // Show closed eye icon (hidden)
            iconSvg.innerHTML = `
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
            `;
            iconSvg.classList.remove('text-medical-blue');
        }
    }
}

// Initialize icons based on input type
document.addEventListener('DOMContentLoaded', function() {
    const usernameField = document.getElementById('username');
    const passwordField = document.getElementById('password');
    const usernameIcon = document.getElementById('username-icon');
    const passwordIcon = document.getElementById('password-icon');
    
    // Set initial icons
    if (usernameField.type === 'text') {
        usernameIcon.innerHTML = `
            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5ZM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5Z"/>
            <path d="M12 9c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3Z"/>
        `;
    }
    
    // Add focus effects to inputs
    const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-medical-blue/20');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-medical-blue/20');
        });
    });
    
    // Show/hide icons based on content
    usernameField.addEventListener('input', function() {
        const icon = document.getElementById('username-icon');
        if (this.value.length > 0) {
            icon.classList.remove('text-gray-400');
            icon.classList.add('text-medical-gray');
        } else {
            icon.classList.remove('text-medical-gray');
            icon.classList.add('text-gray-400');
        }
    });
    
    passwordField.addEventListener('input', function() {
        const icon = document.getElementById('password-icon');
        if (this.value.length > 0) {
            icon.classList.remove('text-gray-400');
            icon.classList.add('text-medical-gray');
        } else {
            icon.classList.remove('text-medical-gray');
            icon.classList.add('text-gray-400');
        }
    });
});
</script>

<style>
/* Custom styles */
.gradient-bg {
    background: linear-gradient(135deg, #1A56DB 0%, #10B981 100%);
}

.gradient-text {
    background: linear-gradient(135deg, #1A56DB 0%, #10B981 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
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

.text-medical-light {
    color: #3B82F6;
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
input:focus {
    box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
}

/* Smooth transitions */
.transition {
    transition: all 0.2s ease-in-out;
}

/* Toggle button styles */
[onclick^="toggleVisibility"] {
    cursor: pointer;
    background: transparent;
    border: none;
    outline: none;
}

[onclick^="toggleVisibility"]:hover svg {
    transform: scale(1.1);
}

[onclick^="toggleVisibility"] svg {
    transition: all 0.2s ease;
}

/* Field container hover effect */
.group:hover input {
    border-color: #9CA3AF;
}

.group:focus-within input {
    border-color: #1A56DB;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .w-48.h-48 {
        width: 36px;
        height: 36px;
    }
    
    .text-3xl {
        font-size: 1.5rem;
    }
}
</style>
@endsection