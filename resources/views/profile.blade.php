@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Header avec bouton retour -->
        <div class="mb-8">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-medical-dark">Mon Profil</h1>
                    <p class="text-medical-gray mt-2">Gérez vos informations personnelles et professionnelles</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition shadow-sm">
                        <svg class="w-5 h-5 mr-2 text-medical-blue" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                        </svg>
                        <span class="text-medical-dark font-medium">Tableau de bord</span>
                    </a>
                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'medecin')
                        <a href="{{ route('patients.index') }}" class="flex items-center px-4 py-2.5 bg-medical-blue text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                            <span>Patients</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Sidebar - Carte d'identité -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden sticky top-8">
                    <!-- Banner gradient -->
                    <div class="gradient-bg h-24 relative">
                        <div class="absolute -bottom-12 left-1/2 transform -translate-x-1/2">
                            <div class="w-24 h-24 rounded-full border-4 border-white bg-white shadow-lg overflow-hidden">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full gradient-bg flex items-center justify-center">
                                        <span class="text-white text-3xl font-bold">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="pt-14 pb-6 px-6 text-center">
                        <h2 class="text-xl font-bold text-medical-dark">{{ Auth::user()->name }}</h2>
                        <p class="text-medical-gray text-sm mt-1">
                            @if(Auth::user()->role == 'medecin')
                                👨‍⚕️ Médecin généraliste
                            @elseif(Auth::user()->role == 'ophtalmologue')
                                👁️ Ophtalmologue
                            @elseif(Auth::user()->role == 'technicien')
                                🔬 Technicien médical
                            @else
                                👤 Utilisateur
                            @endif
                        </p>
                        <p class="text-medical-gray text-sm mt-1">
                            📍 {{ Auth::user()->region ?? 'Région non définie' }}
                        </p>
                        
                        <div class="mt-4 flex justify-center space-x-2">
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                                ● Actif
                            </span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs rounded-full">
                                Compte vérifié
                            </span>
                        </div>
                    </div>

                    <!-- Stats rapides -->
                    <div class="border-t border-gray-100 px-6 py-4">
                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div>
                                <p class="text-2xl font-bold text-medical-blue">{{ $diagnosticsCount ?? 0 }}</p>
                                <p class="text-xs text-medical-gray">Diagnostics</p>
                            </div>
                            <div>
                                <p class="text-2xl font-bold text-medical-blue">{{ $patientsCount ?? 0 }}</p>
                                <p class="text-xs text-medical-gray">Patients</p>
                            </div>
                        </div>
                    </div>

                    <!-- Menu de navigation -->
                    <div class="border-t border-gray-100">
                        <nav class="p-4 space-y-1">
                            <a href="#informations" class="profile-nav-link active flex items-center px-4 py-2 text-medical-gray hover:bg-gray-50 rounded-lg transition group" data-tab="informations">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                                <span>Informations</span>
                            </a>
                            <a href="#securite" class="profile-nav-link flex items-center px-4 py-2 text-medical-gray hover:bg-gray-50 rounded-lg transition group" data-tab="securite">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                                </svg>
                                <span>Sécurité</span>
                            </a>
                            <a href="#statistiques" class="profile-nav-link flex items-center px-4 py-2 text-medical-gray hover:bg-gray-50 rounded-lg transition group" data-tab="statistiques">
                                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                                </svg>
                                <span>Statistiques</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Onglet Informations -->
                <div id="informations-tab" class="profile-tab active">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-xl font-bold text-medical-dark">Informations personnelles</h3>
                            <button onclick="toggleEditMode()" id="editBtn" class="px-4 py-2 text-medical-blue border border-medical-blue rounded-lg hover:bg-medical-blue/5 transition">
                                <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                </svg>
                                Modifier
                            </button>
                        </div>

                        <!-- Formulaire d'édition -->
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-5">
                                <!-- Nom complet -->
                                <div>
                                    <label class="block text-sm font-medium text-medical-dark mb-2">Nom complet</label>
                                    <input type="text" name="name" value="{{ Auth::user()->name }}" 
                                           class="profile-input w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent"
                                           disabled>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-medium text-medical-dark mb-2">Email professionnel</label>
                                    <input type="email" name="email" value="{{ Auth::user()->email }}" 
                                           class="profile-input w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent"
                                           disabled>
                                </div>

                                <!-- Fonction -->
                                <div>
                                    <label class="block text-sm font-medium text-medical-dark mb-2">Fonction</label>
                                    <select name="role" class="profile-input w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent" disabled>
                                        <option value="medecin" {{ Auth::user()->role == 'medecin' ? 'selected' : '' }}>Médecin généraliste</option>
                                        <option value="ophtalmologue" {{ Auth::user()->role == 'ophtalmologue' ? 'selected' : '' }}>Ophtalmologue</option>
                                        <option value="technicien" {{ Auth::user()->role == 'technicien' ? 'selected' : '' }}>Technicien médical</option>
                                    </select>
                                </div>

                                <!-- Région -->
                                <div>
                                    <label class="block text-sm font-medium text-medical-dark mb-2">Région</label>
                                    <select name="region" class="profile-input w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent" disabled>
                                        <option value="Centre" {{ Auth::user()->region == 'Centre' ? 'selected' : '' }}>Centre</option>
                                        <option value="Littoral" {{ Auth::user()->region == 'Littoral' ? 'selected' : '' }}>Littoral</option>
                                        <option value="Ouest" {{ Auth::user()->region == 'Ouest' ? 'selected' : '' }}>Ouest</option>
                                        <option value="Nord" {{ Auth::user()->region == 'Nord' ? 'selected' : '' }}>Nord</option>
                                        <option value="Sud" {{ Auth::user()->region == 'Sud' ? 'selected' : '' }}>Sud</option>
                                        <option value="Est" {{ Auth::user()->region == 'Est' ? 'selected' : '' }}>Est</option>
                                        <option value="Adamaoua" {{ Auth::user()->region == 'Adamaoua' ? 'selected' : '' }}>Adamaoua</option>
                                        <option value="Extrême-Nord" {{ Auth::user()->region == 'Extrême-Nord' ? 'selected' : '' }}>Extrême-Nord</option>
                                    </select>
                                </div>

                                <!-- Téléphone -->
                                <div>
                                    <label class="block text-sm font-medium text-medical-dark mb-2">Téléphone professionnel</label>
                                    <input type="tel" name="phone" value="{{ Auth::user()->phone ?? '' }}" 
                                           class="profile-input w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent"
                                           placeholder="+237 6XX XXX XXX"
                                           disabled>
                                </div>

                                <!-- Avatar - AMÉLIORÉ -->
                                <div>
                                    <label class="block text-sm font-medium text-medical-dark mb-2">Photo de profil</label>
                                    <div class="flex items-center space-x-6">
                                        <!-- Aperçu de l'avatar -->
                                        <div class="relative">
                                            <div class="w-20 h-20 rounded-full border-2 border-gray-200 overflow-hidden shadow-md">
                                                @if(Auth::user()->avatar)
                                                    <img id="avatarPreview" src="{{ Storage::url(Auth::user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                                @else
                                                    <div id="avatarPreview" class="w-full h-full gradient-bg flex items-center justify-center">
                                                        <span class="text-white text-2xl font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div id="changeAvatarOverlay" class="absolute inset-0 bg-black/50 rounded-full flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity cursor-pointer" onclick="document.getElementById('avatarInput').click()">
                                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 6c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6zm-1.31 6.2L9.5 14.39l-1.5-1.5 2.69-2.69 4.5 4.5-2.69 2.69-1.5-1.5 1.31-1.31z"/>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <div class="flex-1">
                                            <input type="file" name="avatar" id="avatarInput" accept="image/*" 
                                                   class="profile-input text-sm text-medical-gray w-full disabled:opacity-50"
                                                   onchange="previewAvatar(this)"
                                                   disabled>
                                            <p class="text-xs text-medical-gray mt-1">Formats acceptés : JPG, PNG, GIF. Taille max : 2MB</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Boutons d'action -->
                                <div id="formActions" class="hidden flex space-x-3 pt-4">
                                    <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                                        Enregistrer
                                    </button>
                                    <button type="button" onclick="toggleEditMode()" class="px-6 py-2 border border-gray-300 text-medical-gray rounded-lg hover:bg-gray-50 transition">
                                        Annuler
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Date d'inscription -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <p class="text-sm text-medical-gray">
                                Membre depuis le {{ Auth::user()->created_at->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Onglet Sécurité -->
                <div id="securite-tab" class="profile-tab hidden">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-medical-dark mb-6">Sécurité du compte</h3>

                        <!-- Changement de mot de passe -->
                        <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
                            @csrf
                            @method('PUT')
                            
                            <div>
                                <label class="block text-sm font-medium text-medical-dark mb-2">Mot de passe actuel</label>
                                <input type="password" name="current_password" required
                                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent"
                                       placeholder="••••••••">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-medical-dark mb-2">Nouveau mot de passe</label>
                                <input type="password" name="password" required
                                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent"
                                       placeholder="••••••••">
                                <p class="text-xs text-medical-gray mt-1">Minimum 8 caractères</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-medical-dark mb-2">Confirmer le mot de passe</label>
                                <input type="password" name="password_confirmation" required
                                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-medical-blue focus:border-transparent"
                                       placeholder="••••••••">
                            </div>

                            <button type="submit" class="px-6 py-2 gradient-bg text-white rounded-lg hover:opacity-90 transition">
                                Changer le mot de passe
                            </button>
                        </form>

                        <!-- Sessions actives -->
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <h4 class="font-semibold text-medical-dark mb-4">Sessions actives</h4>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-medical-blue mr-3" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20 18c1.1 0 1.99-.9 1.99-2L22 6c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2H0v2h24v-2h-4zM4 6h16v10H4V6z"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-medium text-medical-dark">Session actuelle</p>
                                            <p class="text-xs text-medical-gray">{{ request()->ip() }} • {{ now()->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">Active</span>
                                </div>
                            </div>
                        </div>

                        <!-- Journal d'activité récent -->
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <h4 class="font-semibold text-medical-dark mb-4">Dernières activités</h4>
                            <div class="space-y-2">
                                @foreach($recentActivities ?? [] as $activity)
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-medical-gray mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5z"/>
                                    </svg>
                                    <span class="text-medical-gray">{{ $activity }}</span>
                                </div>
                                @endforeach
                                <div class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-medical-gray mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5z"/>
                                    </svg>
                                    <span class="text-medical-gray">Connexion récente - {{ now()->format('d/m/Y H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Onglet Statistiques -->
                <div id="statistiques-tab" class="profile-tab hidden">
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-medical-dark mb-6">Statistiques d'activité</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Diagnostics par mois -->
                            <div class="border border-gray-100 rounded-xl p-4">
                                <h4 class="font-semibold text-medical-dark mb-4">Diagnostics récents</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Ce mois</span>
                                        <span class="font-bold text-medical-blue">{{ $diagnosticsThisMonth ?? 0 }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Mois dernier</span>
                                        <span class="font-bold text-medical-gray">{{ $diagnosticsLastMonth ?? 0 }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Total</span>
                                        <span class="font-bold text-medical-dark">{{ $diagnosticsCount ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Patients -->
                            <div class="border border-gray-100 rounded-xl p-4">
                                <h4 class="font-semibold text-medical-dark mb-4">Patients</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Total patients</span>
                                        <span class="font-bold text-medical-blue">{{ $patientsCount ?? 0 }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Nouveaux ce mois</span>
                                        <span class="font-bold text-medical-gray">{{ $newPatientsThisMonth ?? 0 }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Taux d'utilisation -->
                            <div class="border border-gray-100 rounded-xl p-4">
                                <h4 class="font-semibold text-medical-dark mb-4">Activité</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Connexions (30j)</span>
                                        <span class="font-bold text-medical-blue">{{ $loginCount ?? 0 }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Dernière activité</span>
                                        <span class="font-bold text-medical-gray">{{ $lastActivity ?? now()->format('d/m/Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Performance -->
                            <div class="border border-gray-100 rounded-xl p-4">
                                <h4 class="font-semibold text-medical-dark mb-4">Performance</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Précision moyenne</span>
                                        <span class="font-bold text-green-600">98.5%</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-medical-gray">Temps moyen par diagnostic</span>
                                        <span class="font-bold text-medical-gray">2.3 min</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Graphique d'activité -->
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <h4 class="font-semibold text-medical-dark mb-4">Activité des 7 derniers jours</h4>
                            <div class="flex items-end space-x-2 h-32">
                                @php
                                    $days = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
                                    $activities = $weeklyActivity ?? [5, 8, 12, 7, 15, 10, 6];
                                @endphp
                                @foreach($days as $index => $day)
                                <div class="flex-1 flex flex-col items-center">
                                    <div class="w-full bg-gradient-to-t from-blue-400 to-blue-600 rounded-t-lg transition-all duration-300 hover:opacity-80"
                                         style="height: {{ ($activities[$index] ?? 0) * 2 }}px; max-height: 80px; min-height: 4px;">
                                    </div>
                                    <span class="text-xs text-medical-gray mt-2">{{ $day }}</span>
                                    <span class="text-xs font-bold text-medical-blue">{{ $activities[$index] ?? 0 }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Gestion des onglets
document.querySelectorAll('.profile-nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const tabId = this.getAttribute('data-tab');
        
        document.querySelectorAll('.profile-nav-link').forEach(l => {
            l.classList.remove('active', 'text-medical-blue', 'bg-blue-50');
            l.classList.add('text-medical-gray');
        });
        
        this.classList.add('active', 'text-medical-blue', 'bg-blue-50');
        this.classList.remove('text-medical-gray');
        
        document.querySelectorAll('.profile-tab').forEach(tab => {
            tab.classList.add('hidden');
            tab.classList.remove('active');
        });
        
        const activeTab = document.getElementById(`${tabId}-tab`);
        if (activeTab) {
            activeTab.classList.remove('hidden');
            activeTab.classList.add('active');
        }
        
        window.location.hash = tabId;
    });
});

function activateTabFromHash() {
    const hash = window.location.hash.substring(1);
    if (hash && ['informations', 'securite', 'statistiques'].includes(hash)) {
        const tabLink = document.querySelector(`.profile-nav-link[data-tab="${hash}"]`);
        if (tabLink) {
            tabLink.click();
        }
    }
}

let isEditMode = false;

function toggleEditMode() {
    const inputs = document.querySelectorAll('.profile-input');
    const editBtn = document.getElementById('editBtn');
    const formActions = document.getElementById('formActions');
    const avatarInput = document.getElementById('avatarInput');
    const overlay = document.getElementById('changeAvatarOverlay');
    
    isEditMode = !isEditMode;
    
    inputs.forEach(input => {
        if (input.tagName === 'SELECT' || input.type === 'file') {
            input.disabled = !isEditMode;
        } else {
            input.disabled = !isEditMode;
        }
    });
    
    if (overlay) {
        if (isEditMode) {
            overlay.style.opacity = '0.5';
            overlay.style.cursor = 'pointer';
        } else {
            overlay.style.opacity = '0';
            overlay.style.cursor = 'default';
        }
    }
    
    if (isEditMode) {
        editBtn.innerHTML = `
            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0 0 13 3.06V1h-2v2.06A8.994 8.994 0 0 0 3.06 11H1v2h2.06A8.994 8.994 0 0 0 11 20.94V23h2v-2.06A8.994 8.994 0 0 0 20.94 13H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/>
            </svg>
            Annuler l'édition
        `;
        editBtn.classList.remove('border-medical-blue', 'text-medical-blue');
        editBtn.classList.add('border-red-500', 'text-red-500');
        formActions.classList.remove('hidden');
    } else {
        editBtn.innerHTML = `
            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
            </svg>
            Modifier
        `;
        editBtn.classList.remove('border-red-500', 'text-red-500');
        editBtn.classList.add('border-medical-blue', 'text-medical-blue');
        formActions.classList.add('hidden');
    }
}

function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            if (preview) {
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Avatar" class="w-full h-full object-cover">`;
                    preview.className = 'w-full h-full';
                }
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

@if(session('success'))
    showNotification('{{ session('success') }}', 'success');
@endif

@if(session('error'))
    showNotification('{{ session('error') }}', 'error');
@endif

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } transition-all duration-300 transform translate-x-full`;
    notification.innerHTML = `
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="${type === 'success' ? 'M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z' : 'M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z'}"/>
            </svg>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
        notification.classList.add('translate-x-0');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('translate-x-0');
        notification.classList.add('translate-x-full');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

document.addEventListener('DOMContentLoaded', function() {
    activateTabFromHash();
    
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<svg class="w-5 h-5 inline animate-spin mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Enregistrement...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });
    }
});
</script>

<style>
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

.profile-nav-link.active {
    background-color: #EFF6FF;
    color: #1A56DB;
}

.profile-input:disabled {
    background-color: #F9FAFB;
    cursor: not-allowed;
}

.profile-input:enabled {
    background-color: white;
}

input:focus, select:focus {
    outline: none;
    ring: 2px solid #1A56DB;
}

.profile-tab {
    transition: opacity 0.3s ease-in-out;
}

#avatarPreview {
    transition: all 0.3s ease;
}

#changeAvatarOverlay {
    transition: opacity 0.3s ease;
}

::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #F1F1F1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: #1A56DB;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
    background: #0E3F9E;
}
</style>
@endsection