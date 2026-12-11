@extends('layouts.dashboard')

@section('title', 'Ajouter un Patient - LumiEyes')

@section('breadcrumb')
    Tableau de bord <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    <a href="{{ route('patients.index') }}">Patients</a> <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    Ajouter un patient
@endsection

@section('content')
<div class="patient-create-container">
    <!-- En-tête -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">Ajouter un Nouveau Patient</h1>
            <p class="page-description">Remplissez les informations du patient diabétique</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('patients.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="form-container">
        <form id="patientForm" action="{{ route('patients.store') }}" method="POST">
            @csrf
            
            <div class="form-section">
                <h3><i class="fas fa-user mr-2"></i> Informations Personnelles</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nom">Nom *</label>
                        <input type="text" id="nom" name="nom" required class="form-control" 
                               value="{{ old('nom') }}"
                               placeholder="Entrez le nom">
                        @error('nom')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="prenom">Prénom *</label>
                        <input type="text" id="prenom" name="prenom" required class="form-control"
                               value="{{ old('prenom') }}"
                               placeholder="Entrez le prénom">
                        @error('prenom')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="date_naissance">Date de Naissance *</label>
                        <input type="date" id="date_naissance" name="date_naissance" required 
                               class="form-control" value="{{ old('date_naissance') }}" 
                               max="{{ date('Y-m-d') }}">
                        <div class="age-display" style="margin-top: 8px; color: #3b82f6; font-size: 0.875rem; font-weight: 500;"></div>
                        @error('date_naissance')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="sexe">Sexe *</label>
                        <select id="sexe" name="sexe" required class="form-control">
                            <option value="">Sélectionnez...</option>
                            <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                            <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
                        </select>
                        @error('sexe')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                   
                    <div class="form-group">
                        <label for="status">Statut </label>
                        <select id="status" name="status" required class="form-control">
                            <option value="">Sélectionnez...</option>
                            <option value="actif" {{ old('status', 'actif') == 'actif' ? 'selected' : '' }}>Actif</option>
                            <option value="inactif" {{ old('status') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                            <option value="suivi" {{ old('status') == 'suivi' ? 'selected' : '' }}>En suivi</option>
                            <option value="urgent" {{ old('status') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                        @error('statut')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>       

            <div class="form-section">
                <h3><i class="fas fa-address-card mr-2"></i> Identification</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="numero_cni">Numéro CNI</label>
                        <input type="text" id="numero_cni" name="numero_cni" class="form-control"
                               value="{{ old('numero_cni') }}"
                               placeholder="Numéro de carte d'identité">
                        @error('numero_cni')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-phone mr-2"></i> Contact</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="telephone">Téléphone *</label>
                        <input type="tel" id="telephone" name="telephone" required class="form-control"
                               value="{{ old('telephone') }}"
                               placeholder="Ex: +237 6XX XX XX XX">
                        @error('telephone')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="{{ old('email') }}"
                               placeholder="patient@example.com">
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="adresse">Adresse Complète</label>
                        <textarea id="adresse" name="adresse" class="form-control" rows="3"
                                  placeholder="Rue, quartier, point de repère...">{{ old('adresse') }}</textarea>
                        @error('adresse')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="region">Région *</label>
                        <select id="region" name="region" required class="form-control">
                            <option value="">Sélectionnez une région</option>
                            <option value="Adamaoua" {{ old('region') == 'Adamaoua' ? 'selected' : '' }}>Adamaoua</option>
                            <option value="Centre" {{ old('region') == 'Centre' ? 'selected' : '' }}>Centre</option>
                            <option value="Est" {{ old('region') == 'Est' ? 'selected' : '' }}>Est</option>
                            <option value="Extrême-Nord" {{ old('region') == 'Extrême-Nord' ? 'selected' : '' }}>Extrême-Nord</option>
                            <option value="Littoral" {{ old('region') == 'Littoral' ? 'selected' : '' }}>Littoral</option>
                            <option value="Nord" {{ old('region') == 'Nord' ? 'selected' : '' }}>Nord</option>
                            <option value="Nord-Ouest" {{ old('region') == 'Nord-Ouest' ? 'selected' : '' }}>Nord-Ouest</option>
                            <option value="Ouest" {{ old('region') == 'Ouest' ? 'selected' : '' }}>Ouest</option>
                            <option value="Sud" {{ old('region') == 'Sud' ? 'selected' : '' }}>Sud</option>
                            <option value="Sud-Ouest" {{ old('region') == 'Sud-Ouest' ? 'selected' : '' }}>Sud-Ouest</option>
                        </select>
                        @error('region')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="ville">Ville *</label>
                        <select id="ville" name="ville" required class="form-control">
                            <option value="">Sélectionnez d'abord une région</option>
                            <!-- Les options seront dynamiquement chargées via JavaScript -->
                        </select>
                        @error('ville')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="pays">Pays *</label>
                        <select id="pays" name="pays" required class="form-control">
                            <option value="">Sélectionnez...</option>
                            <option value="Cameroun" {{ old('pays', 'Cameroun') == 'Cameroun' ? 'selected' : '' }}>Cameroun</option>
                            <option value="Autre" {{ old('pays') == 'Autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('pays')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-stethoscope mr-2"></i> Informations Médicales</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="type_diabete">Type de Diabète *</label>
                        <select id="type_diabete" name="type_diabete" required class="form-control">
                            <option value="">Sélectionnez...</option>
                            <option value="Type 1" {{ old('type_diabete') == 'Type 1' ? 'selected' : '' }}>Type 1</option>
                            <option value="Type 2" {{ old('type_diabete') == 'Type 2' ? 'selected' : '' }}>Type 2</option>
                            <option value="Gestationnel" {{ old('type_diabete') == 'Gestationnel' ? 'selected' : '' }}>Gestationnel</option>
                            <option value="Autre" {{ old('type_diabete') == 'Autre' ? 'selected' : '' }}>Autre</option>
                        </select>
                        @error('type_diabete')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="date_diagnostic_diabete">Date du Diagnostic</label>
                        <input type="date" id="date_diagnostic_diabete" name="date_diagnostic_diabete" 
                               class="form-control" value="{{ old('date_diagnostic_diabete') }}"
                               max="{{ date('Y-m-d') }}">
                        @error('date_diagnostic_diabete')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="hba1c_dernier">Dernier HbA1c (%)</label>
                        <input type="number" id="hba1c_dernier" name="hba1c_dernier" step="0.1" min="3" max="15" 
                               class="form-control" value="{{ old('hba1c_dernier') }}"
                               placeholder="Ex: 6.5">
                        @error('hba1c_dernier')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="date_derniere_hba1c">Date du dernier HbA1c</label>
                        <input type="date" id="date_derniere_hba1c" name="date_derniere_hba1c" 
                               class="form-control" value="{{ old('date_derniere_hba1c') }}"
                               max="{{ date('Y-m-d') }}">
                        @error('date_derniere_hba1c')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-clipboard-check mr-2"></i> Facteurs de Risque</h3>
                <div class="checkboxes-grid">
                    <div class="checkbox-group">
                        <input type="checkbox" id="hypertension" name="hypertension" value="1" 
                               {{ old('hypertension') ? 'checked' : '' }}>
                        <label for="hypertension">Hypertension</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="dyslipidemie" name="dyslipidemie" value="1"
                               {{ old('dyslipidemie') ? 'checked' : '' }}>
                        <label for="dyslipidemie">Dyslipidémie</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="obesite" name="obesite" value="1"
                               {{ old('obesite') ? 'checked' : '' }}>
                        <label for="obesite">Obésité</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="tabagisme" name="tabagisme" value="1"
                               {{ old('tabagisme') ? 'checked' : '' }}>
                        <label for="tabagisme">Tabagisme</label>
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="antecedents_familiaux" name="antecedents_familiaux" value="1"
                               {{ old('antecedents_familiaux') ? 'checked' : '' }}>
                        <label for="antecedents_familiaux">Antécédents Familiaux</label>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-file-medical mr-2"></i> Informations Supplémentaires</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="medecin_traitant">Médecin Traitant</label>
                        <input type="text" id="medecin_traitant" name="medecin_traitant" class="form-control"
                               value="{{ old('medecin_traitant') }}"
                               placeholder="Nom du médecin">
                        @error('medecin_traitant')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="telephone_medecin">Téléphone Médecin</label>
                        <input type="tel" id="telephone_medecin" name="telephone_medecin" class="form-control"
                               value="{{ old('telephone_medecin') }}"
                               placeholder="Téléphone du médecin">
                        @error('telephone_medecin')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="mutuelle">Mutuelle</label>
                        <input type="text" id="mutuelle" name="mutuelle" class="form-control"
                               value="{{ old('mutuelle') }}"
                               placeholder="Nom de la mutuelle">
                        @error('mutuelle')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="numero_mutuelle">Numéro Mutuelle</label>
                        <input type="text" id="numero_mutuelle" name="numero_mutuelle" class="form-control"
                               value="{{ old('numero_mutuelle') }}"
                               placeholder="Numéro d'adhérent">
                        @error('numero_mutuelle')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3><i class="fas fa-clipboard-list mr-2"></i> Observations</h3>
                <div class="form-group">
                    <label for="observations">Observations Médicales</label>
                    <textarea id="observations" name="observations" class="form-control" rows="4"
                              placeholder="Notes médicales, allergies, traitements en cours...">{{ old('observations') }}</textarea>
                    @error('observations')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="antecedents">Antécédents Familiaux (Détails)</label>
                    <textarea id="antecedents" name="antecedents" class="form-control" rows="3"
                              placeholder="Antécédents familiaux de diabète ou autres maladies...">{{ old('antecedents') }}</textarea>
                    @error('antecedents')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-footer">
                <button type="button" onclick="history.back()" class="btn btn-secondary">
                    <i class="fas fa-times mr-2"></i> Annuler
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Enregistrer le Patient
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .patient-create-container {
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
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
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .page-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    
    .page-description {
        color: #64748b;
        margin-top: 0.5rem;
        font-size: 1rem;
    }
    
    .alert {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
    }
    
    .alert-danger {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fca5a5;
    }
    
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    
    .btn-back {
        padding: 10px 20px;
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
        transform: translateX(-2px);
    }
    
    .form-container {
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .form-section {
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .form-section h3 {
        font-size: 1.25rem;
        color: #3b82f6;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .form-group.full-width {
        grid-column: 1 / -1;
    }
    
    .form-group {
        margin-bottom: 0;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.75rem;
        color: #475569;
        font-weight: 600;
        font-size: 0.875rem;
        line-height: 1.4;
    }
    
    .form-group label[required]::after {
        content: " *";
        color: #ef4444;
    }
    
    .form-control {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s;
        background: #f8fafc;
        margin-top: 0.25rem;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        background: white;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .form-control::placeholder {
        color: #94a3b8;
    }
    
    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1rem;
        padding-right: 2.5rem;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
        line-height: 1.5;
    }
    
    .error-message {
        display: block;
        margin-top: 0.5rem;
        color: #ef4444;
        font-size: 0.75rem;
        line-height: 1.4;
    }
    
    .checkboxes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.25rem;
        margin-top: 0.5rem;
    }
    
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem;
        border-radius: 6px;
        transition: background-color 0.2s;
    }
    
    .checkbox-group:hover {
        background-color: #f8fafc;
    }
    
    .checkbox-group input[type="checkbox"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
        border-radius: 4px;
    }
    
    .checkbox-group label {
        margin: 0;
        cursor: pointer;
        font-weight: 500;
        color: #475569;
        font-size: 0.875rem;
    }
    
    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding-top: 2.5rem;
        border-top: 1px solid #e2e8f0;
        margin-top: 2rem;
    }
    
    .btn {
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        border: none;
        font-size: 0.875rem;
        min-width: 140px;
    }
    
    .btn-secondary {
        background: #e2e8f0;
        color: #475569;
    }
    
    .btn-secondary:hover {
        background: #cbd5e1;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(102, 126, 234, 0.2);
    }
    
    .age-display {
        padding: 4px 8px;
        background: #dbeafe;
        border-radius: 4px;
        display: inline-block;
        margin-top: 8px;
    }
    
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
        }
        
        .form-container {
            padding: 1.5rem;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        
        .checkboxes-grid {
            grid-template-columns: 1fr;
        }
        
        .form-footer {
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .btn {
            width: 100%;
            min-width: unset;
        }
        
        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
        }
        
        .form-section h3 {
            font-size: 1.125rem;
            margin-bottom: 1.25rem;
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

    // Calcul automatique de l'âge - CORRECTION
    const birthDateInput = document.getElementById('date_naissance');
    const ageDisplay = document.querySelector('.age-display');
    
    if (birthDateInput && ageDisplay) {
        function calculateAge() {
            if (birthDateInput.value) {
                const birthDate = new Date(birthDateInput.value);
                const today = new Date();
                
                // Calcul correct de l'âge
                let age = today.getFullYear() - birthDate.getFullYear();
                const month = today.getMonth() - birthDate.getMonth();
                
                if (month < 0 || (month === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                // Mettre à jour l'affichage
                if (age >= 0) {
                    ageDisplay.textContent = `Âge: ${age} ans`;
                    ageDisplay.style.color = '#3b82f6';
                } else {
                    ageDisplay.textContent = 'Date invalide';
                    ageDisplay.style.color = '#ef4444';
                }
            } else {
                ageDisplay.textContent = '';
            }
        }
        
        birthDateInput.addEventListener('change', calculateAge);
        
        // Calcul initial si déjà une valeur
        if (birthDateInput.value) {
            calculateAge();
        }
    }
    
    // Gestion des villes par région
    const regionSelect = document.getElementById('region');
    const villeSelect = document.getElementById('ville');
    
    if (regionSelect && villeSelect) {
        // Fonction pour mettre à jour les villes
        function updateVilles() {
            const region = regionSelect.value;
            villeSelect.innerHTML = '<option value="">Sélectionnez une ville</option>';
            
            if (region && villesParRegion[region]) {
                villesParRegion[region].forEach(ville => {
                    const option = document.createElement('option');
                    option.value = ville;
                    option.textContent = ville;
                    // Restaurer l'ancienne valeur si elle correspond
                    if (ville === "{{ old('ville') }}") {
                        option.selected = true;
                    }
                    villeSelect.appendChild(option);
                });
                
                villeSelect.disabled = false;
            } else {
                villeSelect.disabled = true;
            }
        }
        
        // Initialiser les villes
        updateVilles();
        
        // Écouter les changements de région
        regionSelect.addEventListener('change', updateVilles);
        
        // Si une région était déjà sélectionnée, mettre à jour les villes
        if (regionSelect.value) {
            updateVilles();
        }
    }
    
    // Format du téléphone
    const phoneInput = document.getElementById('telephone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                // Format pour le Cameroun: +237 XXX XX XX XX
                if (!value.startsWith('237')) {
                    value = '237' + value;
                }
                value = value.substring(0, 12); // Limiter à 12 chiffres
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
    
    // Validation du formulaire
    const form = document.getElementById('patientForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            // Réinitialiser les erreurs
            form.querySelectorAll('.error-message:not([data-original])').forEach(el => el.remove());
            requiredFields.forEach(field => field.style.borderColor = '#e2e8f0');
            
            // Vérifier chaque champ requis
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ef4444';
                    
                    const error = document.createElement('span');
                    error.className = 'error-message';
                    error.textContent = 'Ce champ est requis';
                    field.parentNode.appendChild(error);
                }
            });
            
            // Vérification supplémentaire pour la date de naissance
            if (birthDateInput && birthDateInput.value) {
                const birthDate = new Date(birthDateInput.value);
                const today = new Date();
                if (birthDate > today) {
                    isValid = false;
                    birthDateInput.style.borderColor = '#ef4444';
                    const error = document.createElement('span');
                    error.className = 'error-message';
                    error.textContent = 'La date de naissance ne peut pas être dans le futur';
                    birthDateInput.parentNode.appendChild(error);
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                // Scroller vers la première erreur
                const firstError = form.querySelector('.error-message');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    }
    
    // Réinitialiser les erreurs quand on modifie un champ
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.style.borderColor = '#e2e8f0';
            const error = this.parentNode.querySelector('.error-message:not([data-original])');
            if (error) error.remove();
        });
    });
    
    // Initialiser les anciennes valeurs pour les villes
    @if(old('region') && old('ville'))
        if (regionSelect && villeSelect) {
            setTimeout(() => {
                regionSelect.value = "{{ old('region') }}";
                updateVilles();
                setTimeout(() => {
                    villeSelect.value = "{{ old('ville') }}";
                }, 100);
            }, 100);
        }
    @endif
});
</script>
@endsection