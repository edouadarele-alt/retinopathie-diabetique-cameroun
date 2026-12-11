@extends('layouts.dashboard')

@section('title', 'Modifier Patient - LumiEyes')

@section('breadcrumb')
    Tableau de bord <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    <a href="{{ route('patients.index') }}">Patients</a> <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    Modifier {{ $patient->prenom }} {{ $patient->nom }}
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
@endphp

@section('content')
<div class="patient-edit-page">
    <!-- En-tête -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Modifier le Patient</h1>
            <p class="page-description">Mettez à jour les informations de {{ $patient->prenom }} {{ $patient->nom }}</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('patients.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
        </div>
    </div>

    <!-- Alertes de succès/erreur -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Conteneur du formulaire -->
    <div class="form-wrapper">
        <div class="form-container">
            <!-- Bannière d'information du patient -->
            <div class="patient-banner">
                <div class="banner-content">
                    <div class="patient-id">
                        <span class="id-label">DOSSIER N°</span>
                        <span class="id-value">{{ $patient->code_patient ?? $patient->id }}</span>
                    </div>
                    <h2 class="patient-name">{{ $patient->prenom }} {{ $patient->nom }}</h2>
                    <div class="patient-meta-banner">
                        <span class="patient-age">Âge: {{ $currentAge ?? 'N/A' }} ans</span>
                        <span class="patient-gender">Sexe: {{ $patient->sexe == 'M' ? 'Masculin' : 'Féminin' }}</span>
                        <span class="patient-phone">{{ $patient->telephone ?? 'N/A' }}</span>
                        <span class="patient-status status-{{ $patient->status ?? 'actif' }}">
                            {{ ucfirst($patient->status ?? 'Actif') }}
                        </span>
                    </div>
                </div>
            </div>

            <form id="patientForm" action="{{ route('patients.update', $patient->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Section 1: Informations Personnelles -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user"></i>
                        <h3>Informations Personnelles</h3>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nom">Nom *</label>
                            <input type="text" id="nom" name="nom" required class="form-control" 
                                   value="{{ old('nom', $patient->nom) }}"
                                   placeholder="Entrez le nom">
                            @error('nom')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="prenom">Prénom *</label>
                            <input type="text" id="prenom" name="prenom" required class="form-control"
                                   value="{{ old('prenom', $patient->prenom) }}"
                                   placeholder="Entrez le prénom">
                            @error('prenom')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="date_naissance">Date de Naissance *</label>
                            <input type="date" id="date_naissance" name="date_naissance" required 
                                   class="form-control" value="{{ old('date_naissance', $patient->date_naissance ? $patient->date_naissance->format('Y-m-d') : '') }}" 
                                   max="{{ date('Y-m-d') }}">
                            <div class="age-display" id="ageDisplay">
                                @if($currentAge !== null)
                                    Âge: <span id="calculatedAge">{{ $currentAge }}</span> ans
                                @endif
                            </div>
                            @error('date_naissance')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="sexe">Sexe *</label>
                            <select id="sexe" name="sexe" required class="form-control">
                                <option value="">Sélectionnez...</option>
                                <option value="M" {{ old('sexe', $patient->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('sexe', $patient->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            @error('sexe')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Identification -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-address-card"></i>
                        <h3>Identification</h3>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="numero_cni">Numéro CNI</label>
                            <input type="text" id="numero_cni" name="numero_cni" class="form-control"
                                   value="{{ old('numero_cni', $patient->numero_cni) }}"
                                   placeholder="Numéro de carte d'identité">
                            @error('numero_cni')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 3: Contact -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-phone"></i>
                        <h3>Contact</h3>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="telephone">Téléphone *</label>
                            <input type="tel" id="telephone" name="telephone" required class="form-control"
                                   value="{{ old('telephone', $patient->telephone) }}"
                                   placeholder="Ex: +237 6XX XX XX XX">
                            @error('telephone')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   value="{{ old('email', $patient->email) }}"
                                   placeholder="patient@example.com">
                            @error('email')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="region">Région *</label>
                            <select id="region" name="region" required class="form-control">
                                <option value="">Sélectionnez une région</option>
                                <option value="Adamaoua" {{ old('region', $patient->region) == 'Adamaoua' ? 'selected' : '' }}>Adamaoua</option>
                                <option value="Centre" {{ old('region', $patient->region) == 'Centre' ? 'selected' : '' }}>Centre</option>
                                <option value="Est" {{ old('region', $patient->region) == 'Est' ? 'selected' : '' }}>Est</option>
                                <option value="Extrême-Nord" {{ old('region', $patient->region) == 'Extrême-Nord' ? 'selected' : '' }}>Extrême-Nord</option>
                                <option value="Littoral" {{ old('region', $patient->region) == 'Littoral' ? 'selected' : '' }}>Littoral</option>
                                <option value="Nord" {{ old('region', $patient->region) == 'Nord' ? 'selected' : '' }}>Nord</option>
                                <option value="Nord-Ouest" {{ old('region', $patient->region) == 'Nord-Ouest' ? 'selected' : '' }}>Nord-Ouest</option>
                                <option value="Ouest" {{ old('region', $patient->region) == 'Ouest' ? 'selected' : '' }}>Ouest</option>
                                <option value="Sud" {{ old('region', $patient->region) == 'Sud' ? 'selected' : '' }}>Sud</option>
                                <option value="Sud-Ouest" {{ old('region', $patient->region) == 'Sud-Ouest' ? 'selected' : '' }}>Sud-Ouest</option>
                            </select>
                            @error('region')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="ville">Ville *</label>
                            <select id="ville" name="ville" required class="form-control">
                                <option value="">Sélectionnez d'abord une région</option>
                            </select>
                            @error('ville')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="pays">Pays *</label>
                            <select id="pays" name="pays" required class="form-control">
                                <option value="">Sélectionnez...</option>
                                <option value="Cameroun" {{ old('pays', $patient->pays) == 'Cameroun' ? 'selected' : '' }}>Cameroun</option>
                                <option value="Autre" {{ old('pays', $patient->pays) == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('pays')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="adresse">Adresse Complète</label>
                        <textarea id="adresse" name="adresse" class="form-control" rows="2"
                                  placeholder="Rue, quartier, point de repère...">{{ old('adresse', $patient->adresse) }}</textarea>
                        @error('adresse')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Section 4: Informations Médicales -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-stethoscope"></i>
                        <h3>Informations Médicales</h3>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="type_diabete">Type de Diabète *</label>
                            <select id="type_diabete" name="type_diabete" required class="form-control">
                                <option value="">Sélectionnez...</option>
                                <option value="Type 1" {{ old('type_diabete', $patient->type_diabete) == 'Type 1' ? 'selected' : '' }}>Type 1</option>
                                <option value="Type 2" {{ old('type_diabete', $patient->type_diabete) == 'Type 2' ? 'selected' : '' }}>Type 2</option>
                                <option value="Gestationnel" {{ old('type_diabete', $patient->type_diabete) == 'Gestationnel' ? 'selected' : '' }}>Gestationnel</option>
                                <option value="Autre" {{ old('type_diabete', $patient->type_diabete) == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('type_diabete')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="date_diagnostic_diabete">Date du Diagnostic</label>
                            <input type="date" id="date_diagnostic_diabete" name="date_diagnostic_diabete" 
                                   class="form-control" value="{{ old('date_diagnostic_diabete', $patient->date_diagnostic_diabete ? $patient->date_diagnostic_diabete->format('Y-m-d') : '') }}"
                                   max="{{ date('Y-m-d') }}">
                            @error('date_diagnostic_diabete')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="hba1c_dernier">Dernier HbA1c (%)</label>
                            <input type="number" id="hba1c_dernier" name="hba1c_dernier" step="0.1" min="3" max="15" 
                                   class="form-control" value="{{ old('hba1c_dernier', $patient->hba1c_dernier) }}"
                                   placeholder="Ex: 6.5">
                            @error('hba1c_dernier')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="date_derniere_hba1c">Date du dernier HbA1c</label>
                            <input type="date" id="date_derniere_hba1c" name="date_derniere_hba1c" 
                                   class="form-control" value="{{ old('date_derniere_hba1c', $patient->date_derniere_hba1c ? $patient->date_derniere_hba1c->format('Y-m-d') : '') }}"
                                   max="{{ date('Y-m-d') }}">
                            @error('date_derniere_hba1c')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 5: Statut du Patient -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user-check"></i>
                        <h3>Statut du Patient</h3>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="status">Statut *</label> <!-- CORRIGÉ: 'status' au lieu de 'statut' -->
                            <select id="status" name="status" required class="form-control">
                                <option value="">Sélectionnez...</option>
                                <option value="actif" {{ old('status', $patient->status ?? 'actif') == 'actif' ? 'selected' : '' }}>Actif</option>
                                <option value="inactif" {{ old('status', $patient->status ?? 'actif') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                <option value="suivi" {{ old('status', $patient->status ?? 'actif') == 'suivi' ? 'selected' : '' }}>En suivi</option>
                                <option value="urgent" {{ old('status', $patient->status ?? 'actif') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                            @error('status')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 6: Facteurs de Risque -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-clipboard-check"></i>
                        <h3>Facteurs de Risque</h3>
                    </div>
                    <div class="checkboxes-grid">
                        <div class="checkbox-group">
                            <input type="checkbox" id="hypertension" name="hypertension" value="1" 
                                   {{ old('hypertension', $patient->hypertension) ? 'checked' : '' }}>
                            <label for="hypertension">Hypertension</label>
                        </div>
                        
                        <div class="checkbox-group">
                            <input type="checkbox" id="dyslipidemie" name="dyslipidemie" value="1"
                                   {{ old('dyslipidemie', $patient->dyslipidemie) ? 'checked' : '' }}>
                            <label for="dyslipidemie">Dyslipidémie</label>
                        </div>
                        
                        <div class="checkbox-group">
                            <input type="checkbox" id="obesite" name="obesite" value="1"
                                   {{ old('obesite', $patient->obesite) ? 'checked' : '' }}>
                            <label for="obesite">Obésité</label>
                        </div>
                        
                        <div class="checkbox-group">
                            <input type="checkbox" id="tabagisme" name="tabagisme" value="1"
                                   {{ old('tabagisme', $patient->tabagisme) ? 'checked' : '' }}>
                            <label for="tabagisme">Tabagisme</label>
                        </div>
                        
                        <div class="checkbox-group">
                            <input type="checkbox" id="antecedents_familiaux" name="antecedents_familiaux" value="1"
                                   {{ old('antecedents_familiaux', $patient->antecedents_familiaux) ? 'checked' : '' }}>
                            <label for="antecedents_familiaux">Antécédents Familiaux</label>
                        </div>
                    </div>
                </div>

                <!-- Section 7: Informations Supplémentaires -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-file-medical"></i>
                        <h3>Informations Supplémentaires</h3>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="medecin_traitant">Médecin Traitant</label>
                            <input type="text" id="medecin_traitant" name="medecin_traitant" class="form-control"
                                   value="{{ old('medecin_traitant', $patient->medecin_traitant) }}"
                                   placeholder="Nom du médecin">
                            @error('medecin_traitant')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="telephone_medecin">Téléphone Médecin</label>
                            <input type="tel" id="telephone_medecin" name="telephone_medecin" class="form-control"
                                   value="{{ old('telephone_medecin', $patient->telephone_medecin) }}"
                                   placeholder="Téléphone du médecin">
                            @error('telephone_medecin')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="mutuelle">Mutuelle</label>
                            <input type="text" id="mutuelle" name="mutuelle" class="form-control"
                                   value="{{ old('mutuelle', $patient->mutuelle) }}"
                                   placeholder="Nom de la mutuelle">
                            @error('mutuelle')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="numero_mutuelle">Numéro Mutuelle</label>
                            <input type="text" id="numero_mutuelle" name="numero_mutuelle" class="form-control"
                                   value="{{ old('numero_mutuelle', $patient->numero_mutuelle) }}"
                                   placeholder="Numéro d'adhérent">
                            @error('numero_mutuelle')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 8: Observations -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-clipboard-list"></i>
                        <h3>Observations</h3>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="observations">Observations Médicales</label>
                            <textarea id="observations" name="observations" class="form-control" rows="3"
                                      placeholder="Notes médicales, allergies, traitements en cours...">{{ old('observations', $patient->observations) }}</textarea>
                            @error('observations')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="antecedents">Antécédents Familiaux (Détails)</label>
                            <textarea id="antecedents" name="antecedents" class="form-control" rows="3"
                                      placeholder="Antécédents familiaux de diabète ou autres maladies...">{{ old('antecedents', $patient->antecedents) }}</textarea>
                            @error('antecedents')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="form-actions">
                    <button type="button" onclick="history.back()" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styles de base */
    .patient-edit-page {
        width: 100%;
        min-height: calc(100vh - 70px);
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
    }
    
    .form-wrapper {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    
    .form-container {
        width: 100%;
        max-width: 1000px;
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    /* Bannière patient */
    .patient-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .patient-id {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }
    
    .id-label {
        font-size: 0.75rem;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .id-value {
        background: rgba(255, 255, 255, 0.2);
        padding: 2px 10px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .patient-name {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0 0 0.75rem 0;
    }
    
    .patient-meta-banner {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        font-size: 0.875rem;
        opacity: 0.9;
        align-items: center;
    }
    
    .patient-status {
        padding: 4px 10px;
        border-radius: 16px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .status-actif { background: rgba(209, 250, 229, 0.3); color: #d1fae5; }
    .status-inactif { background: rgba(243, 244, 246, 0.3); color: #f3f4f6; }
    .status-suivi { background: rgba(254, 243, 199, 0.3); color: #fef3c7; }
    .status-urgent { background: rgba(254, 226, 226, 0.3); color: #fee2e2; }
    
    /* Alertes améliorées */
    .alert {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto 1.5rem auto;
        border-radius: 8px;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        border: none;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border-left: 4px solid #10b981;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #dc2626;
        border-left: 4px solid #ef4444;
    }
    
    .close {
        margin-left: auto;
        background: none;
        border: none;
        font-size: 1.5rem;
        opacity: 0.7;
        cursor: pointer;
        padding: 0;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    
    .close:hover {
        opacity: 1;
        background: rgba(0, 0, 0, 0.1);
    }
    
    /* En-tête de page */
    .page-header {
        width: 100%;
        max-width: 1200px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 auto 1.5rem auto;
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
    
    .btn-back {
        padding: 0.75rem 1.25rem;
        background: #e2e8f0;
        color: #475569;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-back:hover {
        background: #cbd5e1;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Sections du formulaire */
    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .form-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .section-title i {
        color: #3b82f6;
        font-size: 1.125rem;
    }
    
    .section-title h3 {
        font-size: 1.125rem;
        color: #1e293b;
        margin: 0;
        font-weight: 600;
    }
    
    /* Grille et champs */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }
    
    .form-group {
        margin-bottom: 0;
    }
    
    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s;
        background: #f8fafc;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        background: white;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    /* Checkboxes */
    .checkboxes-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-top: 0.5rem;
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem;
        border-radius: 6px;
        transition: all 0.2s;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    
    .checkbox-group:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    
    /* Age display */
    .age-display {
        padding: 4px 8px;
        background: #dbeafe;
        border-radius: 4px;
        display: inline-block;
        margin-top: 6px;
        font-size: 0.75rem;
        color: #1e40af;
        font-weight: 500;
    }
    
    /* Boutons d'action */
    .form-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
        padding-top: 2rem;
        margin-top: 2rem;
        border-top: 1px solid #e2e8f0;
    }
    
    .btn {
        padding: 0.875rem 2rem;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        border: none;
        font-size: 0.875rem;
        min-width: 160px;
        height: 44px;
        gap: 0.5rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(102, 126, 234, 0.25);
    }
    
    .btn-secondary {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-secondary:hover {
        background: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .checkboxes-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .patient-banner {
            padding: 1rem;
        }
        
        .patient-name {
            font-size: 1.5rem;
        }
        
        .patient-meta-banner {
            flex-direction: column;
            gap: 0.5rem;
            align-items: flex-start;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            min-width: unset;
        }
    }
    
    @media (max-width: 480px) {
        .checkboxes-grid {
            grid-template-columns: 1fr;
        }
        
        .patient-edit-page {
            padding: 10px;
        }
        
        .form-container {
            padding: 15px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Données des villes par région
    const villesParRegion = {
        'Adamaoua': ['Ngaoundéré', 'Meiganga', 'Tibati', 'Banyo', 'Djohong'],
        'Centre': ['Yaoundé', 'Mbalmayo', 'Monatélé', 'Nanga Eboko', 'Obala', 'Okola'],
        'Est': ['Bertoua', 'Batouri', 'Abong-Mbang', 'Dimako', 'Garoua-Boulaï'],
        'Extrême-Nord': ['Maroua', 'Kousséri', 'Mokolo', 'Yagoua', 'Kaélé', 'Mora'],
        'Littoral': ['Douala', 'Edéa', 'Nkongsamba', 'Loum', 'Manjo', 'Mbanga'],
        'Nord': ['Garoua', 'Guider', 'Pitoa', 'Figuil', 'Lagdo', 'Rey Bouba'],
        'Nord-Ouest': ['Bamenda', 'Kumbo', 'Wum', 'Nkambe', 'Ndop', 'Bali'],
        'Ouest': ['Bafoussam', 'Dschang', 'Foumban', 'Mbouda', 'Bandjoun', 'Baham'],
        'Sud': ['Ebolowa', 'Kribi', 'Sangmélima', 'Mvangue', 'Ambam', 'Lolodorf'],
        'Sud-Ouest': ['Buéa', 'Limbe', 'Kumba', 'Mamfe', 'Tiko', 'Mundemba']
    };

    // Calcul automatique de l'âge
    const birthDateInput = document.getElementById('date_naissance');
    const ageDisplay = document.getElementById('ageDisplay');
    
    if (birthDateInput && ageDisplay) {
        function calculateAge() {
            if (birthDateInput.value) {
                const birthDate = new Date(birthDateInput.value);
                const today = new Date();
                
                let age = today.getFullYear() - birthDate.getFullYear();
                const month = today.getMonth() - birthDate.getMonth();
                
                if (month < 0 || (month === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                // S'assurer que l'âge n'est jamais négatif
                if (age < 0) age = Math.abs(age);
                age = Math.floor(age);
                
                let calculatedAgeSpan = document.getElementById('calculatedAge');
                if (calculatedAgeSpan) {
                    calculatedAgeSpan.textContent = age;
                } else {
                    ageDisplay.innerHTML = `Âge: <span id="calculatedAge">${age}</span> ans`;
                }
                
                ageDisplay.style.display = 'inline-block';
            } else {
                ageDisplay.style.display = 'none';
            }
        }
        
        birthDateInput.addEventListener('change', calculateAge);
        if (birthDateInput.value) calculateAge();
    }
    
    // Gestion des villes par région
    const regionSelect = document.getElementById('region');
    const villeSelect = document.getElementById('ville');
    
    if (regionSelect && villeSelect) {
        function updateVilles() {
            const region = regionSelect.value;
            const currentVille = "{{ old('ville', $patient->ville) }}";
            
            villeSelect.innerHTML = '<option value="">Sélectionnez une ville</option>';
            
            if (region && villesParRegion[region]) {
                villesParRegion[region].forEach(ville => {
                    const option = document.createElement('option');
                    option.value = ville;
                    option.textContent = ville;
                    if (ville === currentVille) {
                        option.selected = true;
                    }
                    villeSelect.appendChild(option);
                });
                
                villeSelect.disabled = false;
            } else {
                villeSelect.disabled = true;
            }
        }
        
        // Initialiser avec la région existante
        if (regionSelect.value) {
            setTimeout(updateVilles, 100);
        }
        
        regionSelect.addEventListener('change', updateVilles);
    }
    
    // Format du téléphone
    const phoneInput = document.getElementById('telephone');
    const doctorPhoneInput = document.getElementById('telephone_medecin');
    
    function formatPhoneNumber(input) {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                if (!value.startsWith('237')) {
                    value = '237' + value;
                }
                value = value.substring(0, 12);
                if (value.length >= 3) {
                    e.target.value = '+' + value.replace(/(\d{3})(\d{2})(\d{2})(\d{2})/, '$1 $2 $3 $4');
                } else {
                    e.target.value = '+' + value;
                }
            } else {
                e.target.value = '';
            }
        });
    }
    
    if (phoneInput) formatPhoneNumber(phoneInput);
    if (doctorPhoneInput) formatPhoneNumber(doctorPhoneInput);
    
    // Auto-dismiss des alertes après 5 secondes
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const closeBtn = alert.querySelector('.close');
            if (closeBtn) {
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }
        }, 5000);
    });
    
    // Validation du formulaire
    const form = document.getElementById('patientForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            // Réinitialiser les erreurs
            form.querySelectorAll('.error-message:not([data-original])').forEach(el => el.remove());
            requiredFields.forEach(field => {
                field.style.borderColor = '#e2e8f0';
                field.style.boxShadow = 'none';
            });
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ef4444';
                    field.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
                    
                    const error = document.createElement('span');
                    error.className = 'error-message';
                    error.textContent = 'Ce champ est requis';
                    field.parentNode.appendChild(error);
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                const firstError = form.querySelector('.error-message');
                if (firstError) {
                    firstError.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'center' 
                    });
                }
            }
        });
    }
});
</script>
@endsection