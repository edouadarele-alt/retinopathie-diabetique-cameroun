@extends('layouts.dashboard')

@section('title', 'Dossier Patient - LumiEyes')

@section('breadcrumb')
    Tableau de bord <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    <a href="{{ route('patients.index') }}">Patients</a> <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    Dossier de {{ $patient->prenom }} {{ $patient->nom }}
@endsection

@php
    // Fonction pour calculer l'âge
    function calculateCleanAge($birthDate) {
        if (!$birthDate) return null;
        
        try {
            $age = \Carbon\Carbon::parse($birthDate)->diffInYears(now());
            return $age >= 0 ? (int) $age : 0;
        } catch (\Exception $e) {
            return null;
        }
    }
    
    $currentAge = calculateCleanAge($patient->date_naissance);
    
    // Statistiques
    $consultationsCount = $patient->consultations->count();
    $analysesCount = $patient->eyeImages->count();
    $rapportsCount = $patient->rapports->count();
    
    // Dernière consultation
    $derniereConsultation = $patient->consultations->sortByDesc('created_at')->first();
    
    // Dernière analyse
    $derniereAnalyse = $patient->eyeImages->sortByDesc('created_at')->first();
    
    // Dernier rapport
    $dernierRapport = $patient->rapports->sortByDesc('created_at')->first();
    
    // Récupérer les analyses par œil
    $analysesOeilGauche = $patient->eyeImages->where('oeil', 'gauche')->sortByDesc('created_at');
    $analysesOeilDroit = $patient->eyeImages->where('oeil', 'droit')->sortByDesc('created_at');
    
    // Dernière analyse de chaque œil
    $derniereAnalyseGauche = $analysesOeilGauche->first();
    $derniereAnalyseDroite = $analysesOeilDroit->first();
    
    // Préparer les activités pour l'historique avec toutes les informations
    $allActivities = collect();
    
    // Ajouter les consultations avec tous les détails
    foreach($patient->consultations->sortByDesc('created_at') as $consultation) {
        // Récupérer le nom du médecin depuis la relation
        $medecinNom = 'Non spécifié';
        if ($consultation->relationLoaded('medecin') && $consultation->medecin) {
            $medecinNom = $consultation->medecin->name ?? 'Non spécifié';
        } elseif ($consultation->medecin_id) {
            $medecin = \App\Models\User::find($consultation->medecin_id);
            $medecinNom = $medecin ? $medecin->name : 'Médecin #' . $consultation->medecin_id;
        }
        
        // Récupérer le statut avec une valeur par défaut
        $statut = $consultation->statut ?? 'réalisée';
        $statutLabels = [
            'réalisée' => 'Réalisée',
            'realisee' => 'Réalisée',
            'planifiée' => 'Planifiée',
            'planifiee' => 'Planifiée',
            'annulée' => 'Annulée',
            'annulee' => 'Annulée',
            'en_attente' => 'En attente',
            'terminee' => 'Terminée',
            'realise' => 'Réalisée'
        ];
        $statutLabel = $statutLabels[strtolower($statut)] ?? ucfirst($statut);
        
        // Récupérer la date de consultation
        $dateConsultation = 'Non spécifiée';
        if ($consultation->date_consultation) {
            $dateConsultation = $consultation->date_consultation instanceof \Carbon\Carbon 
                ? $consultation->date_consultation->format('d/m/Y') 
                : date('d/m/Y', strtotime($consultation->date_consultation));
        }
        
        $allActivities->push([
            'date' => $consultation->created_at,
            'type' => 'consultation',
            'titre' => 'Consultation médicale',
            'description' => $consultation->motif ?? 'Consultation de suivi',
            'details' => [
                'Médecin' => $medecinNom,
                'Motif' => $consultation->motif ?? 'Non spécifié',
                'Diagnostic' => $consultation->diagnostic ?? 'Non spécifié',
                'Prescription' => $consultation->prescription ?? 'Aucune',
                'Observations' => $consultation->observations ?? 'Aucune',
                'Statut' => $statutLabel,
                'Date de la consultation' => $dateConsultation
            ],
            'icone' => 'fas fa-stethoscope',
            'couleur' => 'consultation',
            'id' => $consultation->id,
            'route' => 'consultations.show',
            'statut' => $statut,
            'statut_label' => $statutLabel,
            'medecin_nom' => $medecinNom,
            'motif' => $consultation->motif ?? 'Non spécifié',
            'diagnostic' => $consultation->diagnostic ?? 'Non spécifié'
        ]);
    }
    
    // Ajouter les analyses avec tous les détails
    foreach($patient->eyeImages->sortByDesc('created_at') as $analyse) {
        $oeilLabel = $analyse->oeil == 'gauche' ? 'Œil gauche' : 'Œil droit';
        $allActivities->push([
            'date' => $analyse->created_at,
            'type' => 'analyse',
            'titre' => 'Analyse des yeux - ' . $oeilLabel,
            'description' => $analyse->type_analyse ?? 'Analyse standard',
            'details' => [
                'Œil analysé' => $oeilLabel,
                'Type d\'analyse' => $analyse->type_analyse ?? 'Standard',
                'Résultat' => $analyse->resultat ?? 'En attente',
                'Grade' => $analyse->grade_retinopathie ?? 'Non évalué',
                'Observations' => $analyse->observations ?? 'Aucune',
                'Image' => $analyse->image_path ? 'Disponible' : 'Non disponible'
            ],
            'icone' => 'fas fa-eye',
            'couleur' => 'analyse',
            'id' => $analyse->id,
            'route' => 'analyses.show',
            'image_path' => $analyse->image_path,
            'oeil' => $analyse->oeil,
            'grade' => $analyse->grade_retinopathie ?? 'Non évalué'
        ]);
    }
    
    // Ajouter les rapports avec tous les détails
    foreach($patient->rapports->sortByDesc('created_at') as $rapport) {
        // Utiliser la relation directe analysis_id pour compter les analyses
        $analysesCountInRapport = $rapport->analysis_id ? 1 : 0;
        
        // Vérifier si le rapport a des analyses dans le contenu JSON
        if ($rapport->contenu && isset($rapport->contenu['analyses_ids'])) {
            $analysesCountInRapport = count($rapport->contenu['analyses_ids']);
        }
        
        // Récupérer le nom du créateur
        $createurNom = 'Inconnu';
        if ($rapport->relationLoaded('user') && $rapport->user) {
            $createurNom = $rapport->user->name;
        } elseif ($rapport->relationLoaded('medecin') && $rapport->medecin) {
            $createurNom = $rapport->medecin->name;
        } elseif ($rapport->medecin_id) {
            $medecin = \App\Models\User::find($rapport->medecin_id);
            $createurNom = $medecin ? $medecin->name : 'Médecin #' . $rapport->medecin_id;
        } elseif ($rapport->user_id) {
            $user = \App\Models\User::find($rapport->user_id);
            $createurNom = $user ? $user->name : 'Utilisateur #' . $rapport->user_id;
        }
        
        $allActivities->push([
            'date' => $rapport->created_at,
            'type' => 'rapport',
            'titre' => 'Rapport médical',
            'description' => $rapport->titre ?? 'Rapport de suivi',
            'details' => [
                'Titre' => $rapport->titre ?? 'Non spécifié',
                'Type' => $rapport->type ?? 'Standard',
                'Conclusion' => $rapport->resume_diagnostic ?? ($rapport->conclusion ?? 'Non spécifiée'),
                'Analyses incluses' => $analysesCountInRapport . ' analyse(s)',
                'Créé par' => $createurNom,
                'Statut' => $rapport->statut ?? 'Brouillon',
                'Niveau d\'urgence' => $rapport->niveau_urgence ?? 'Routine',
                'Grade OD' => $rapport->grade_od ?? 'N/A',
                'Grade OG' => $rapport->grade_og ?? 'N/A'
            ],
            'icone' => 'fas fa-file-medical',
            'couleur' => 'rapport',
            'id' => $rapport->id,
            'route' => 'rapports.show',
            'statut' => $rapport->statut ?? 'brouillon'
        ]);
    }
    
    // Trier toutes les activités par date décroissante (plus récent d'abord)
    $allActivities = $allActivities->sortByDesc('date');
    
    // Grouper par mois pour un meilleur affichage
    $activitiesByMonth = $allActivities->groupBy(function($activity) {
        return $activity['date']->format('F Y');
    });
@endphp

@section('content')
<div class="patient-dossier-page">
    <!-- En-tête -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Dossier Patient</h1>
            <p class="page-description">Consultation complète du dossier médical</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('patients.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
            <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-edit">
                <i class="fas fa-edit mr-2"></i> Modifier
            </a>
            <a href="{{ route('patients.nouvelle-analyse', $patient->id) }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Nouvelle Analyse
            </a>
        </div>
    </div>

    <!-- Bannière patient -->
    <div class="patient-banner">
        <div class="banner-content">
            <div class="patient-id">
                <span class="id-label">DOSSIER N°</span>
                <span class="id-value">{{ $patient->code_patient ?? $patient->id }}</span>
            </div>
            <div class="patient-header">
                <div class="patient-avatar">
                    {{ strtoupper(substr($patient->prenom, 0, 1)) }}{{ strtoupper(substr($patient->nom, 0, 1)) }}
                </div>
                <div class="patient-info">
                    <h2 class="patient-name">{{ $patient->prenom }} {{ $patient->nom }}</h2>
                    <div class="patient-meta">
                        <span class="patient-age"><i class="fas fa-birthday-cake"></i> {{ $currentAge ?? 'N/A' }} ans</span>
                        <span class="patient-gender"><i class="fas fa-venus-mars"></i> {{ $patient->sexe == 'M' ? 'Masculin' : 'Féminin' }}</span>
                        <span class="patient-status status-{{ $patient->status ?? 'actif' }}">
                            <i class="fas fa-circle"></i> {{ ucfirst($patient->status ?? 'Actif') }}
                        </span>
                        <span class="patient-type type-{{ strtolower(str_replace(' ', '-', $patient->type_diabete ?? 'non-specifie')) }}">
                            {{ $patient->type_diabete ?? 'Non spécifié' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="patient-contact">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span>{{ $patient->telephone ?? 'Non renseigné' }}</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>{{ $patient->email ?? 'Non renseigné' }}</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $patient->adresse ?: 'Non renseigné' }}</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map"></i>
                    <span>{{ $patient->ville ?: '' }}, {{ $patient->region ?: '' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon consultations">
                <i class="fas fa-stethoscope"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $consultationsCount }}</h3>
                <p class="stat-label">Consultations</p>
            </div>
            @if($derniereConsultation)
                <div class="stat-footer">
                    Dernière: {{ $derniereConsultation->created_at->format('d/m/Y') }}
                </div>
            @endif
        </div>
        
        <div class="stat-card">
            <div class="stat-icon analyses">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $analysesCount }}</h3>
                <p class="stat-label">Analyses</p>
            </div>
            @if($derniereAnalyse)
                <div class="stat-footer">
                    Dernière: {{ $derniereAnalyse->created_at->format('d/m/Y') }}
                </div>
            @endif
        </div>
        
        <div class="stat-card">
            <div class="stat-icon rapports">
                <i class="fas fa-file-medical"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $rapportsCount }}</h3>
                <p class="stat-label">Rapports</p>
            </div>
            @if($dernierRapport)
                <div class="stat-footer">
                    Dernier: {{ $dernierRapport->created_at->format('d/m/Y') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Onglets principaux -->
    <div class="tabs-container">
        <ul class="tabs-nav">
            <li class="active" data-tab="informations"><i class="fas fa-user"></i> Informations</li>
            <li data-tab="analyses"><i class="fas fa-eye"></i> Analyses ({{ $analysesCount }})</li>
            <li data-tab="consultations"><i class="fas fa-stethoscope"></i> Consultations ({{ $consultationsCount }})</li>
            <li data-tab="rapports"><i class="fas fa-file-medical"></i> Rapports ({{ $rapportsCount }})</li>
            <li data-tab="historique"><i class="fas fa-history"></i> Historique</li>
        </ul>
        
        <div class="tabs-content">
            <!-- Onglet 1: Informations -->
            <div class="tab-pane active" id="informations">
                <div class="info-grid">
                    <!-- Informations Personnelles -->
                    <div class="info-section">
                        <h3><i class="fas fa-user"></i> Informations Personnelles</h3>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Nom complet:</span>
                                <span class="info-value">{{ $patient->nom }} {{ $patient->prenom }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Date de naissance:</span>
                                <span class="info-value">
                                    {{ $patient->date_naissance ? $patient->date_naissance->format('d/m/Y') : 'Non renseigné' }}
                                    @if($currentAge)
                                        <span class="info-badge">({{ $currentAge }} ans)</span>
                                    @endif
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Sexe:</span>
                                <span class="info-value">{{ $patient->sexe == 'M' ? 'Masculin' : 'Féminin' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Numéro CNI:</span>
                                <span class="info-value">{{ $patient->numero_cni ?? 'Non renseigné' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact -->
                    <div class="info-section">
                        <h3><i class="fas fa-phone"></i> Contact</h3>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Téléphone:</span>
                                <span class="info-value">{{ $patient->telephone ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value">{{ $patient->email ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Adresse:</span>
                                <span class="info-value">{{ $patient->adresse ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Localisation:</span>
                                <span class="info-value">
                                    {{ $patient->ville ? $patient->ville . ', ' : '' }}
                                    {{ $patient->region ? $patient->region . ', ' : '' }}
                                    {{ $patient->pays ?? 'Non renseigné' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informations Médicales -->
                    <div class="info-section">
                        <h3><i class="fas fa-stethoscope"></i> Informations Médicales</h3>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Type de diabète:</span>
                                <span class="info-value">{{ $patient->type_diabete ?? 'Non spécifié' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Date diagnostic:</span>
                                <span class="info-value">
                                    {{ $patient->date_diagnostic_diabete ? $patient->date_diagnostic_diabete->format('d/m/Y') : 'Non renseigné' }}
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Dernier HbA1c:</span>
                                <span class="info-value">
                                    {{ $patient->hba1c_dernier ? $patient->hba1c_dernier . '%' : 'Non renseigné' }}
                                    @if($patient->date_derniere_hba1c)
                                        <span class="info-badge">({{ $patient->date_derniere_hba1c->format('d/m/Y') }})</span>
                                    @endif
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Statut:</span>
                                <span class="info-value status-badge status-{{ $patient->status ?? 'actif' }}">
                                    {{ ucfirst($patient->status ?? 'Actif') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Facteurs de Risque -->
                    <div class="info-section">
                        <h3><i class="fas fa-clipboard-check"></i> Facteurs de Risque</h3>
                        <div class="risk-factors">
                            @if($patient->hypertension)
                                <span class="risk-badge hypertension">Hypertension</span>
                            @endif
                            @if($patient->dyslipidemie)
                                <span class="risk-badge dyslipidemie">Dyslipidémie</span>
                            @endif
                            @if($patient->obesite)
                                <span class="risk-badge obesite">Obésité</span>
                            @endif
                            @if($patient->tabagisme)
                                <span class="risk-badge tabagisme">Tabagisme</span>
                            @endif
                            @if($patient->antecedents_familiaux)
                                <span class="risk-badge antecedents">Antécédents familiaux</span>
                            @endif
                            @if(!$patient->hypertension && !$patient->dyslipidemie && !$patient->obesite && !$patient->tabagisme && !$patient->antecedents_familiaux)
                                <span class="no-risks">Aucun facteur de risque identifié</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Informations Supplémentaires -->
                    <div class="info-section full-width">
                        <h3><i class="fas fa-file-medical"></i> Informations Supplémentaires</h3>
                        <div class="info-grid-details">
                            <div class="info-item">
                                <span class="info-label">Médecin traitant:</span>
                                <span class="info-value">{{ $patient->medecin_traitant ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Téléphone médecin:</span>
                                <span class="info-value">{{ $patient->telephone_medecin ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Mutuelle:</span>
                                <span class="info-value">{{ $patient->mutuelle ?? 'Non renseigné' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Numéro mutuelle:</span>
                                <span class="info-value">{{ $patient->numero_mutuelle ?? 'Non renseigné' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Observations -->
                    @if($patient->observations || $patient->antecedents)
                    <div class="info-section full-width">
                        <h3><i class="fas fa-clipboard-list"></i> Observations</h3>
                        <div class="observations-grid">
                            @if($patient->observations)
                            <div class="observation-item">
                                <h4>Observations médicales</h4>
                                <div class="observation-content">
                                    {{ $patient->observations }}
                                </div>
                            </div>
                            @endif
                            
                            @if($patient->antecedents)
                            <div class="observation-item">
                                <h4>Antécédents familiaux</h4>
                                <div class="observation-content">
                                    {{ $patient->antecedents }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Onglet 2: Analyses -->
            <div class="tab-pane" id="analyses">
                <div class="tab-header">
                    <h3><i class="fas fa-eye"></i> Analyses des yeux</h3>
                    <a href="{{ route('patients.nouvelle-analyse', $patient->id) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Nouvelle analyse
                    </a>
                </div>
                
                @if($patient->eyeImages->count() > 0)
                <div class="analyses-grid">
                    @foreach($patient->eyeImages->sortByDesc('created_at') as $analyse)
                    <div class="analyse-card">
                        <div class="analyse-header">
                            <div class="analyse-type">
                                <i class="fas fa-eye"></i>
                                {{ $analyse->oeil == 'gauche' ? 'Œil gauche' : 'Œil droit' }}
                            </div>
                            <div class="analyse-date">
                                {{ $analyse->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        
                        <div class="analyse-content">
                            @if($analyse->image_path)
                            <div class="analyse-image">
                                <img src="{{ asset('storage/' . $analyse->image_path) }}" 
                                     alt="Analyse {{ $analyse->oeil }}" 
                                     onclick="openImageModal('{{ asset('storage/' . $analyse->image_path) }}')">
                            </div>
                            @endif
                            
                            <div class="analyse-info">
                                <div class="info-row">
                                    <span class="info-label">Type:</span>
                                    <span class="info-value">{{ $analyse->type_analyse ?? 'Analyse standard' }}</span>
                                </div>
                                @if($analyse->resultat)
                                <div class="info-row">
                                    <span class="info-label">Résultat:</span>
                                    <span class="info-value">{{ $analyse->resultat }}</span>
                                </div>
                                @endif
                                @if($analyse->observations)
                                <div class="info-row">
                                    <span class="info-label">Observations:</span>
                                    <span class="info-value">{{ Str::limit($analyse->observations, 100) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="analyse-footer">
                            <a href="#" class="btn btn-view" onclick="openImageModal('{{ asset('storage/' . $analyse->image_path) }}')">
                                <i class="fas fa-expand"></i> Voir en grand
                            </a>
                            @if($analyse->rapport)
                            <a href="{{ route('rapports.show', $analyse->rapport->id) }}" class="btn btn-report">
                                <i class="fas fa-file-medical"></i> Voir rapport
                            </a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-eye-slash"></i>
                    <h3>Aucune analyse disponible</h3>
                    <p>Ce patient n'a pas encore d'analyse d'yeux enregistrée.</p>
                    <a href="{{ route('patients.nouvelle-analyse', $patient->id) }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Effectuer une première analyse
                    </a>
                </div>
                @endif
            </div>
            
            <!-- Onglet 3: Consultations -->
            <div class="tab-pane" id="consultations">
                <div class="tab-header">
                    <h3><i class="fas fa-stethoscope"></i> Consultations</h3>
                    <button class="btn btn-primary btn-sm" onclick="openConsultationModal()">
                        <i class="fas fa-plus"></i> Nouvelle consultation
                    </button>
                </div>
                
                @if($patient->consultations->count() > 0)
                <div class="consultations-list">
                    @foreach($patient->consultations->sortByDesc('created_at') as $consultation)
                    <div class="consultation-card">
                        <div class="consultation-header">
                            <div class="consultation-date">
                                <i class="fas fa-calendar"></i>
                                {{ $consultation->created_at->format('d/m/Y') }}
                                <span class="time">{{ $consultation->created_at->format('H:i') }}</span>
                            </div>
                            <div class="consultation-doctor">
                                <i class="fas fa-user-md"></i>
                                @php
                                    $medecinNom = 'Non spécifié';
                                    if ($consultation->relationLoaded('medecin') && $consultation->medecin) {
                                        $medecinNom = $consultation->medecin->name;
                                    } elseif ($consultation->medecin_id) {
                                        $medecin = \App\Models\User::find($consultation->medecin_id);
                                        $medecinNom = $medecin ? $medecin->name : 'Médecin #' . $consultation->medecin_id;
                                    }
                                @endphp
                                {{ $medecinNom }}
                            </div>
                        </div>
                        
                        <div class="consultation-content">
                            <div class="consultation-info">
                                <div class="info-row">
                                    <span class="info-label">Motif:</span>
                                    <span class="info-value">{{ $consultation->motif ?? 'Non spécifié' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Diagnostic:</span>
                                    <span class="info-value">{{ $consultation->diagnostic ?? 'Non spécifié' }}</span>
                                </div>
                                @if($consultation->prescription)
                                <div class="info-row">
                                    <span class="info-label">Prescription:</span>
                                    <span class="info-value">{{ Str::limit($consultation->prescription, 150) }}</span>
                                </div>
                                @endif
                            </div>
                            
                            @if($consultation->observations)
                            <div class="consultation-observations">
                                <h4>Observations</h4>
                                <p>{{ $consultation->observations }}</p>
                            </div>
                            @endif
                        </div>
                        
                        <div class="consultation-footer">
                            <span class="consultation-status status-{{ $consultation->statut ?? 'realisee' }}">
                                {{ ucfirst($consultation->statut ?? 'Réalisée') }}
                            </span>
                            <div class="consultation-actions">
                                <button class="btn btn-sm btn-view" onclick="viewConsultation({{ $consultation->id }})">
                                    <i class="fas fa-eye"></i> Détails
                                </button>
                                <button class="btn btn-sm btn-edit" onclick="editConsultation({{ $consultation->id }})">
                                    <i class="fas fa-edit"></i> Modifier
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-stethoscope"></i>
                    <h3>Aucune consultation enregistrée</h3>
                    <p>Ce patient n'a pas encore de consultation médicale.</p>
                    <button class="btn btn-primary" onclick="openConsultationModal()">
                        <i class="fas fa-plus"></i> Ajouter une consultation
                    </button>
                </div>
                @endif
            </div>
            
            <!-- Onglet 4: Rapports -->
            <div class="tab-pane" id="rapports">
                <div class="tab-header">
                    <h3><i class="fas fa-file-medical"></i> Rapports médicaux</h3>
                    <button class="btn btn-primary btn-sm" onclick="openRapportModal()">
                        <i class="fas fa-plus"></i> Nouveau rapport
                    </button>
                </div>
                
                @if($patient->rapports->count() > 0)
                <div class="rapports-list">
                    @foreach($patient->rapports->sortByDesc('created_at') as $rapport)
                    <div class="rapport-card">
                        <div class="rapport-header">
                            <div class="rapport-title">
                                <i class="fas fa-file-medical"></i>
                                {{ $rapport->titre ?? 'Rapport médical' }}
                            </div>
                            <div class="rapport-date">
                                {{ $rapport->created_at->format('d/m/Y') }}
                            </div>
                        </div>
                        
                        <div class="rapport-content">
                            <div class="rapport-info">
                                <div class="info-row">
                                    <span class="info-label">Type:</span>
                                    <span class="info-value">{{ $rapport->type ?? 'Rapport standard' }}</span>
                                </div>
                                @if($rapport->analysis_id)
                                <div class="info-row">
                                    <span class="info-label">Analyse associée:</span>
                                    <span class="info-value">Analyse #{{ $rapport->analysis_id }}</span>
                                </div>
                                @endif
                                @if($rapport->resume_diagnostic)
                                <div class="info-row">
                                    <span class="info-label">Conclusion:</span>
                                    <span class="info-value">{{ Str::limit($rapport->resume_diagnostic, 200) }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <!-- Affichage des analyses du rapport -->
                            @if($rapport->analysis_id)
                            <div class="rapport-analyses">
                                <h4><i class="fas fa-eye"></i> Analyse incluse dans ce rapport</h4>
                                <div class="analyses-included">
                                    @php
                                        $analyse = \App\Models\EyeImage::where('id', $rapport->analysis_id)->first();
                                    @endphp
                                    @if($analyse)
                                    <div class="analyse-included-item">
                                        <span class="oeil-badge {{ $analyse->oeil == 'gauche' ? 'oeil-gauche' : 'oeil-droit' }}">
                                            <i class="fas fa-eye"></i>
                                            {{ $analyse->oeil == 'gauche' ? 'Œil gauche' : 'Œil droit' }}
                                        </span>
                                        <span class="analyse-resultat">{{ $analyse->resultat ?? 'Résultat non spécifié' }}</span>
                                        <span class="analyse-date-small">{{ $analyse->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <div class="rapport-footer">
                            <div class="rapport-actions">
                                <a href="{{ route('rapports.show', $rapport->id) }}" class="btn btn-view">
                                    <i class="fas fa-eye"></i> Consulter
                                </a>
                                <a href="{{ route('rapports.download', $rapport->id) }}" class="btn btn-download">
                                    <i class="fas fa-download"></i> Télécharger
                                </a>
                                @if(Auth::id() == $rapport->user_id)
                                <button class="btn btn-edit" onclick="editRapport({{ $rapport->id }})">
                                    <i class="fas fa-edit"></i> Modifier
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-file-medical-alt"></i>
                    <h3>Aucun rapport disponible</h3>
                    <p>Ce patient n'a pas encore de rapport médical.</p>
                    <button class="btn btn-primary" onclick="openRapportModal()">
                        <i class="fas fa-plus"></i> Créer un rapport
                    </button>
                </div>
                @endif
            </div>
            
            <!-- Onglet 5: Historique -->
            <div class="tab-pane" id="historique">
                <div class="tab-header">
                    <h3><i class="fas fa-history"></i> Historique des activités</h3>
                    <div class="historique-filters">
                        <button class="btn btn-sm filter-btn active" data-filter="all">
                            <i class="fas fa-list"></i> Tous
                        </button>
                        <button class="btn btn-sm filter-btn" data-filter="consultation">
                            <i class="fas fa-stethoscope"></i> Consultations
                        </button>
                        <button class="btn btn-sm filter-btn" data-filter="analyse">
                            <i class="fas fa-eye"></i> Analyses
                        </button>
                        <button class="btn btn-sm filter-btn" data-filter="rapport">
                            <i class="fas fa-file-medical"></i> Rapports
                        </button>
                    </div>
                </div>
                
                <div class="timeline" id="timelineContainer">
                    @if($allActivities->count() > 0)
                        @foreach($activitiesByMonth as $month => $activities)
                            <div class="timeline-month">
                                <div class="month-header">
                                    <h4><i class="fas fa-calendar-alt"></i> {{ $month }}</h4>
                                    <span class="month-count">{{ $activities->count() }} activité(s)</span>
                                </div>
                                
                                @foreach($activities as $activity)
                                <div class="timeline-item" data-type="{{ $activity['type'] }}">
                                    <div class="timeline-marker {{ $activity['couleur'] }}">
                                        <i class="{{ $activity['icone'] }}"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <div class="timeline-date">
                                                <i class="fas fa-clock"></i>
                                                {{ $activity['date']->format('d/m/Y à H:i') }}
                                            </div>
                                            <span class="timeline-badge badge-{{ $activity['type'] }}">
                                                {{ ucfirst($activity['type']) }}
                                            </span>
                                        </div>
                                        
                                        <h4 class="timeline-title">{{ $activity['titre'] }}</h4>
                                        <p class="timeline-description">{{ $activity['description'] }}</p>
                                        
                                        @if($activity['type'] == 'consultation' && isset($activity['medecin_nom']))
                                            <div class="timeline-medecin">
                                                <i class="fas fa-user-md"></i>
                                                <strong>Médecin :</strong> {{ $activity['medecin_nom'] }}
                                                @if(isset($activity['statut_label']))
                                                    <span class="consultation-status-badge status-{{ $activity['statut'] ?? 'realisee' }}">
                                                        {{ $activity['statut_label'] }}
                                                    </span>
                                                @endif
                                                @if(isset($activity['motif']) && $activity['motif'] != 'Non spécifié')
                                                    <span class="consultation-motif-badge">
                                                        <i class="fas fa-file-medical"></i> {{ $activity['motif'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                        
                                        @if(isset($activity['details']) && count($activity['details']) > 0)
                                        <div class="timeline-details">
                                            <div class="details-grid">
                                                @foreach($activity['details'] as $label => $value)
                                                <div class="detail-item">
                                                    <span class="detail-label">{{ $label }}</span>
                                                    <span class="detail-value">{{ $value }}</span>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif
                                        
                                        @if($activity['type'] == 'analyse' && isset($activity['image_path']) && $activity['image_path'])
                                        <div class="timeline-image">
                                            <img src="{{ asset('storage/' . $activity['image_path']) }}" 
                                                 alt="Image analyse" 
                                                 onclick="openImageModal('{{ asset('storage/' . $activity['image_path']) }}')"
                                                 style="max-height: 150px; width: auto; border-radius: 6px; cursor: pointer;">
                                            @if(isset($activity['grade']) && $activity['grade'] != 'Non évalué')
                                                <span class="grade-badge grade-{{ strtolower($activity['grade']) }}">
                                                    Grade {{ $activity['grade'] }}
                                                </span>
                                            @endif
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h3>Aucun historique disponible</h3>
                            <p>Ce patient n'a pas encore d'activité enregistrée.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour afficher l'image en grand -->
<div id="imageModal" class="modal">
    <div class="modal-content">
        <span class="close-modal">&times;</span>
        <img id="modalImage" src="" alt="Image agrandie">
    </div>
</div>

<style>
    /* Styles de base */
    .patient-dossier-page {
        padding: 20px;
        background: #f8fafc;
        min-height: 100vh;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    
    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    
    .page-description {
        color: #64748b;
        margin-top: 0.5rem;
        font-size: 1rem;
    }
    
    .header-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    /* Boutons */
    .btn {
        padding: 0.75rem 1.25rem;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        border: none;
        text-decoration: none;
        font-size: 0.875rem;
    }
    
    .btn-back {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-back:hover {
        background: #cbd5e1;
        transform: translateY(-1px);
    }
    
    .btn-edit {
        background: #3b82f6;
        color: white;
    }
    
    .btn-edit:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(102, 126, 234, 0.2);
    }
    
    .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.8125rem;
    }
    
    .btn-view {
        background: #3b82f6;
        color: white;
    }
    
    .btn-view:hover {
        background: #2563eb;
    }
    
    .btn-download {
        background: #8b5cf6;
        color: white;
    }
    
    .btn-download:hover {
        background: #7c3aed;
    }
    
    .btn-report {
        background: #10b981;
        color: white;
    }
    
    /* Bannière patient */
    .patient-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .patient-id {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .id-label {
        font-size: 0.75rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .id-value {
        background: rgba(255, 255, 255, 0.2);
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .patient-header {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .patient-avatar {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .patient-info h2 {
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 0.5rem 0;
    }
    
    .patient-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    
    .patient-meta span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        opacity: 0.9;
    }
    
    .patient-status {
        padding: 4px 10px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.2);
    }
    
    .status-actif { background: rgba(34, 197, 94, 0.3); }
    .status-inactif { background: rgba(107, 114, 128, 0.3); }
    .status-suivi { background: rgba(245, 158, 11, 0.3); }
    .status-urgent { background: rgba(239, 68, 68, 0.3); }
    
    .patient-type {
        padding: 4px 10px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.2);
    }
    
    .type-type-1 { background: rgba(59, 130, 246, 0.3); }
    .type-type-2 { background: rgba(168, 85, 247, 0.3); }
    .type-gestationnel { background: rgba(236, 72, 153, 0.3); }
    .type-autre { background: rgba(107, 114, 128, 0.3); }
    
    .patient-contact {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .contact-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    /* Statistiques */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: transform 0.2s;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        color: white;
    }
    
    .stat-icon.consultations { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); }
    .stat-icon.analyses { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
    .stat-icon.rapports { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    
    .stat-content h3 {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 0.25rem 0;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
        margin: 0;
    }
    
    .stat-footer {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
        font-size: 0.75rem;
        color: #94a3b8;
    }
    
    /* Onglets */
    .tabs-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    
    .tabs-nav {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        overflow-x: auto;
    }
    
    .tabs-nav li {
        padding: 1rem 1.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
        color: #64748b;
        white-space: nowrap;
        border-bottom: 3px solid transparent;
        transition: all 0.2s;
    }
    
    .tabs-nav li:hover {
        color: #3b82f6;
        background: #f1f5f9;
    }
    
    .tabs-nav li.active {
        color: #3b82f6;
        border-bottom-color: #3b82f6;
        background: white;
    }
    
    .tabs-content {
        padding: 2rem;
    }
    
    .tab-pane {
        display: none;
    }
    
    .tab-pane.active {
        display: block;
    }
    
    .tab-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .tab-header h3 {
        font-size: 1.25rem;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .historique-filters {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .filter-btn {
        background: #f1f5f9;
        color: #64748b;
    }
    
    .filter-btn.active {
        background: #3b82f6;
        color: white;
    }
    
    .filter-btn:hover {
        background: #e2e8f0;
    }
    
    .filter-btn.active:hover {
        background: #2563eb;
    }
    
    /* Informations */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }
    
    .info-section {
        background: #f8fafc;
        border-radius: 10px;
        padding: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .info-section.full-width {
        grid-column: 1 / -1;
    }
    
    .info-section h3 {
        font-size: 1.125rem;
        color: #3b82f6;
        margin: 0 0 1rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .info-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    
    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    
    .info-label {
        font-weight: 600;
        color: #475569;
        font-size: 0.875rem;
        min-width: 150px;
    }
    
    .info-value {
        color: #1e293b;
        text-align: right;
        flex: 1;
        font-size: 0.875rem;
    }
    
    .info-badge {
        background: #dbeafe;
        color: #1e40af;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        margin-left: 0.5rem;
    }
    
    .status-badge {
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    /* Facteurs de risque */
    .risk-factors {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .risk-badge {
        padding: 6px 12px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .risk-badge.hypertension { background: #fee2e2; color: #dc2626; }
    .risk-badge.dyslipidemie { background: #fef3c7; color: #d97706; }
    .risk-badge.obesite { background: #d1fae5; color: #059669; }
    .risk-badge.tabagisme { background: #e0e7ff; color: #4f46e5; }
    .risk-badge.antecedents { background: #f3e8ff; color: #7c3aed; }
    
    .no-risks {
        color: #94a3b8;
        font-style: italic;
        font-size: 0.875rem;
    }
    
    /* Observations */
    .observations-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }
    
    .observation-item h4 {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0 0 0.5rem 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .observation-content {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        font-size: 0.875rem;
        line-height: 1.6;
        color: #475569;
        max-height: 200px;
        overflow-y: auto;
    }
    
    /* Analyses */
    .analyses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }
    
    .analyse-card {
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: transform 0.2s;
    }
    
    .analyse-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .analyse-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: white;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .analyse-type {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        color: #3b82f6;
    }
    
    .analyse-date {
        font-size: 0.75rem;
        color: #64748b;
    }
    
    .analyse-content {
        padding: 1rem;
    }
    
    .analyse-image img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        transition: transform 0.2s;
    }
    
    .analyse-image img:hover {
        transform: scale(1.02);
    }
    
    .analyse-info {
        margin-top: 1rem;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }
    
    .analyse-footer {
        padding: 1rem;
        background: white;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }
    
    /* Consultations et Rapports */
    .consultations-list,
    .rapports-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .consultation-card,
    .rapport-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.2s;
    }
    
    .consultation-card:hover,
    .rapport-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .consultation-header,
    .rapport-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .consultation-date,
    .rapport-date {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        color: #475569;
    }
    
    .time {
        font-weight: normal;
        color: #64748b;
    }
    
    .consultation-doctor,
    .rapport-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
    }
    
    .consultation-content,
    .rapport-content {
        padding: 1rem;
    }
    
    .consultation-observations {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
    }
    
    .consultation-observations h4 {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0 0 0.5rem 0;
    }
    
    .consultation-footer,
    .rapport-footer {
        padding: 1rem;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .consultation-actions,
    .rapport-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .consultation-status {
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .status-realisee { background: #d1fae5; color: #059669; }
    .status-planifiee { background: #dbeafe; color: #1d4ed8; }
    .status-annulee { background: #fee2e2; color: #dc2626; }
    
    /* Styles pour l'historique - consultations */
    .timeline-medecin {
        background: #f0f7ff;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        margin: 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        border-left: 3px solid #3b82f6;
    }
    
    .timeline-medecin i {
        color: #3b82f6;
    }
    
    .consultation-status-badge {
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }
    
    .consultation-status-badge.status-realisee,
    .consultation-status-badge.status-réalisée,
    .consultation-status-badge.status-terminee {
        background: #d1fae5;
        color: #059669;
    }
    
    .consultation-status-badge.status-planifiee,
    .consultation-status-badge.status-planifiée {
        background: #dbeafe;
        color: #1d4ed8;
    }
    
    .consultation-status-badge.status-annulee,
    .consultation-status-badge.status-annulée {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .consultation-status-badge.status-en_attente {
        background: #fef3c7;
        color: #d97706;
    }
    
    .consultation-motif-badge {
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
        background: #e0e7ff;
        color: #4338ca;
        margin-left: 0.5rem;
    }
    
    .consultation-motif-badge i {
        margin-right: 0.2rem;
    }
    
    /* Grade badges pour les analyses */
    .grade-badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }
    
    .grade-badge.grade-r0 { background: #d1fae5; color: #059669; }
    .grade-badge.grade-r1 { background: #dbeafe; color: #1d4ed8; }
    .grade-badge.grade-r2 { background: #fef3c7; color: #d97706; }
    .grade-badge.grade-r3 { background: #fed7aa; color: #c2410c; }
    .grade-badge.grade-r4 { background: #fee2e2; color: #dc2626; }
    .grade-badge.grade-non-évalué { background: #e5e7eb; color: #4b5563; }
    
    /* Analyses dans le rapport */
    .rapport-analyses {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 2px solid #e2e8f0;
    }
    
    .rapport-analyses h4 {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0 0 0.75rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .analyses-included {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .analyse-included-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        background: #f8fafc;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }
    
    .oeil-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    
    .oeil-gauche {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .oeil-droit {
        background: #fef3c7;
        color: #92400e;
    }
    
    .analyse-resultat {
        flex: 1;
        font-size: 0.875rem;
        color: #1e293b;
    }
    
    .analyse-date-small {
        font-size: 0.75rem;
        color: #94a3b8;
    }
    
    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e2e8f0;
    }
    
    .timeline-month {
        margin-bottom: 2rem;
    }
    
    .month-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 1rem;
        background: #f1f5f9;
        border-radius: 8px;
        margin-bottom: 1rem;
    }
    
    .month-header h4 {
        margin: 0;
        color: #1e293b;
        font-size: 1rem;
    }
    
    .month-count {
        font-size: 0.75rem;
        color: #64748b;
        background: white;
        padding: 2px 10px;
        border-radius: 12px;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
        padding-left: 2rem;
        transition: opacity 0.3s;
    }
    
    .timeline-item.hidden {
        display: none;
    }
    
    .timeline-marker {
        position: absolute;
        left: -1rem;
        top: 0;
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 1;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .timeline-marker.consultation { background: #3b82f6; }
    .timeline-marker.analyse { background: #8b5cf6; }
    .timeline-marker.rapport { background: #10b981; }
    
    .timeline-content {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 1rem;
        transition: all 0.2s;
    }
    
    .timeline-content:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .timeline-date {
        font-size: 0.75rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    
    .timeline-badge {
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .badge-consultation {
        background: #dbeafe;
        color: #1d4ed8;
    }
    
    .badge-analyse {
        background: #ede9fe;
        color: #6d28d9;
    }
    
    .badge-rapport {
        background: #d1fae5;
        color: #059669;
    }
    
    .timeline-title {
        font-size: 1rem;
        color: #1e293b;
        margin: 0 0 0.25rem 0;
    }
    
    .timeline-description {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0 0 0.75rem 0;
    }
    
    .timeline-details {
        background: #f8fafc;
        border-radius: 6px;
        padding: 0.75rem;
        margin: 0.5rem 0;
    }
    
    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem 1rem;
    }
    
    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 0.25rem 0;
        font-size: 0.8125rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .detail-item:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        color: #64748b;
        font-weight: 500;
    }
    
    .detail-value {
        color: #1e293b;
        text-align: right;
        max-width: 60%;
    }
    
    .timeline-image {
        margin: 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .timeline-image img {
        max-height: 150px;
        width: auto;
        border-radius: 6px;
        cursor: pointer;
        border: 1px solid #e2e8f0;
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #64748b;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .empty-state h3 {
        font-size: 1.5rem;
        margin: 0 0 0.5rem 0;
        color: #475569;
    }
    
    .empty-state p {
        margin-bottom: 2rem;
    }
    
    /* Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        align-items: center;
        justify-content: center;
    }
    
    .modal-content {
        max-width: 90%;
        max-height: 90%;
        position: relative;
    }
    
    .modal-content img {
        width: 100%;
        height: auto;
        border-radius: 8px;
    }
    
    .close-modal {
        position: absolute;
        top: -40px;
        right: 0;
        color: white;
        font-size: 2rem;
        cursor: pointer;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .header-actions {
            width: 100%;
            flex-direction: column;
        }
        
        .patient-header {
            flex-direction: column;
            text-align: center;
        }
        
        .patient-meta {
            justify-content: center;
        }
        
        .patient-contact {
            flex-direction: column;
            gap: 1rem;
        }
        
        .tabs-nav {
            flex-direction: column;
        }
        
        .tabs-nav li {
            justify-content: center;
        }
        
        .info-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        
        .info-value {
            text-align: left;
        }
        
        .consultation-footer,
        .rapport-footer {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .consultation-actions,
        .rapport-actions {
            width: 100%;
            justify-content: flex-start;
        }
        
        .analyse-included-item {
            flex-wrap: wrap;
        }
        
        .detail-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        
        .detail-value {
            text-align: left;
            max-width: 100%;
        }
        
        .details-grid {
            grid-template-columns: 1fr;
        }
        
        .timeline-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .historique-filters {
            width: 100%;
            justify-content: center;
        }
        
        .tab-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .timeline-medecin {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des onglets
    const tabs = document.querySelectorAll('.tabs-nav li');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            tabPanes.forEach(pane => pane.classList.remove('active'));
            
            this.classList.add('active');
            
            const tabId = this.getAttribute('data-tab');
            const targetPane = document.getElementById(tabId);
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });
    
    // Filtres de l'historique
    const filterBtns = document.querySelectorAll('.filter-btn');
    const timelineItems = document.querySelectorAll('.timeline-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            timelineItems.forEach(item => {
                if (filter === 'all') {
                    item.classList.remove('hidden');
                } else {
                    const type = item.getAttribute('data-type');
                    if (type === filter) {
                        item.classList.remove('hidden');
                    } else {
                        item.classList.add('hidden');
                    }
                }
            });
        });
    });
    
    // Modal pour les images
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    const closeModal = document.querySelector('.close-modal');
    
    window.openImageModal = function(imageSrc) {
        modal.style.display = 'flex';
        modalImg.src = imageSrc;
    }
    
    closeModal.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    // Fonction pour télécharger une image
    window.downloadImage = function(imagePath) {
        const link = document.createElement('a');
        link.download = 'image-' + Date.now() + '.jpg';
        link.href = '/storage/' + imagePath;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };
    
    // Fonctions pour les consultations
    window.openConsultationModal = function() {
        alert('Fonctionnalité à implémenter : Ajouter une consultation');
    }
    
    window.viewConsultation = function(id) {
        alert('Fonctionnalité à implémenter : Voir consultation #' + id);
    }
    
    window.editConsultation = function(id) {
        alert('Fonctionnalité à implémenter : Modifier consultation #' + id);
    }
    
    window.viewAnalyse = function(id) {
        alert('Fonctionnalité à implémenter : Voir analyse #' + id);
    }
    
    // Fonctions pour les rapports
    window.openRapportModal = function() {
        alert('Fonctionnalité à implémenter : Ajouter un rapport');
    }
    
    window.editRapport = function(id) {
        alert('Fonctionnalité à implémenter : Modifier rapport #' + id);
    }
    
    // Auto-sélection de l'onglet depuis l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam) {
        const targetTab = document.querySelector(`[data-tab="${tabParam}"]`);
        if (targetTab) {
            targetTab.click();
        }
    }
});
</script>
@endsection