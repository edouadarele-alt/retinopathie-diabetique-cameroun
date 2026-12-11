@extends('layouts.dashboard')

@section('title', 'Nouvelle Analyse - LumiEyes')

@section('breadcrumb')
    Tableau de bord <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    Patients <i class="fas fa-chevron-right ml-2 mr-2"></i> 
    Analyse IA
@endsection

@section('content')
<div class="analysis-page">
    <!-- En-tête -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-camera-retro mr-3"></i>
                Nouveau Diagnostic IA
            </h1>
            <p class="page-description">Analyse du fond d'œil par intelligence artificielle</p>
            
            <div class="patient-info-card">
                <div class="patient-avatar-large">
                    {{ strtoupper(substr($patient->prenom, 0, 1)) }}{{ strtoupper(substr($patient->nom, 0, 1)) }}
                </div>
                <div class="patient-details-large">
                    <h3>{{ $patient->prenom }} {{ $patient->nom }}</h3>
                    <div class="patient-meta">
                        <span class="meta-item">
                            <i class="fas fa-id-card"></i> {{ $patient->code_patient }}
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-birthday-cake"></i> 
                            {{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->age . ' ans' : 'Âge non spécifié' }}
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-stethoscope"></i> {{ $patient->type_diabete }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Étapes de l'analyse -->
    <div class="analysis-steps">
        <div class="steps-container">
            <div class="step active" id="step1">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h4>Patient</h4>
                    <p>Sélection du patient</p>
                </div>
                <div class="step-check">
                    <i class="fas fa-check"></i>
                </div>
            </div>
            
            <div class="step" id="step2">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h4>Image</h4>
                    <p>Upload du fond d'œil</p>
                </div>
            </div>
            
            <div class="step" id="step3">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h4>Analyse</h4>
                    <p>Analyse par IA</p>
                </div>
            </div>
            
            <div class="step" id="step4">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h4>Résultats</h4>
                    <p>Rapport et recommandations</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire d'upload d'image -->
    <div class="analysis-form-container" id="uploadSection">
        <div class="form-header">
            <h2><i class="fas fa-upload mr-2"></i> Télécharger l'image du fond d'œil</h2>
            <p>Sélectionnez une image de rétine au format JPG, PNG ou JPEG (max 10MB)</p>
        </div>
        
        <form id="analysisForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="patient_id" value="{{ $patient->id }}">
            
            <div class="form-grid">
                <!-- Sélection de l'œil -->
                <div class="form-group">
                    <label for="oeil">
                        <i class="fas fa-eye mr-2"></i> Œil à analyser
                    </label>
                    <div class="eye-selection">
                        <label class="eye-option">
                            <input type="radio" name="oeil" value="OD" checked>
                            <div class="eye-box">
                                <i class="fas fa-eye"></i>
                                <span>Œil Droit (OD)</span>
                            </div>
                        </label>
                        <label class="eye-option">
                            <input type="radio" name="oeil" value="OG">
                            <div class="eye-box">
                                <i class="fas fa-eye"></i>
                                <span>Œil Gauche (OG)</span>
                            </div>
                        </label>
                    </div>
                </div>
                
                <!-- Type d'analyse -->
                <div class="form-group">
                    <label for="analysis_type">
                        <i class="fas fa-brain mr-2"></i> Type d'analyse
                    </label>
                    <select class="form-control" name="analysis_type" id="analysis_type">
                        <option value="standard">Standard (Recommandé)</option>
                        <option value="advanced">Avancée</option>
                        <option value="custom">Personnalisée</option>
                    </select>
                    <small class="form-text">L'analyse standard est optimale pour la plupart des cas</small>
                </div>
            </div>
            
            <!-- Zone de dépôt d'image -->
            <div class="upload-area" id="dropArea">
                <div class="upload-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <h3>Glissez-déposez votre image ici</h3>
                <p>ou cliquez pour parcourir vos fichiers</p>
                <input type="file" id="imageInput" name="image" accept=".jpg,.jpeg,.png,.gif" style="display: none;">
                <button type="button" class="btn btn-primary" onclick="document.getElementById('imageInput').click()">
                    <i class="fas fa-folder-open mr-2"></i> Sélectionner une image
                </button>
                <div class="file-info" id="fileInfo"></div>
            </div>
            
            <!-- Prévisualisation -->
            <div class="image-preview-container" id="previewContainer" style="display: none;">
                <h4><i class="fas fa-image mr-2"></i> Aperçu</h4>
                <div class="image-preview" id="imagePreview"></div>
                <button type="button" class="btn btn-secondary" onclick="clearImage()">
                    <i class="fas fa-times mr-2"></i> Changer d'image
                </button>
            </div>
            
            <!-- Observatios -->
            <div class="form-group">
                <label for="observations">
                    <i class="fas fa-notes-medical mr-2"></i> Observations (optionnel)
                </label>
                <textarea class="form-control" name="observations" id="observations" 
                          rows="3" placeholder="Notes additionnelles..."></textarea>
            </div>
            
            <!-- Boutons -->
            <div class="form-actions">
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>
                <button type="submit" class="btn btn-primary" id="analyzeBtn" disabled>
                    <i class="fas fa-play mr-2"></i> Démarrer l'analyse IA
                </button>
            </div>
        </form>
    </div>

    <!-- Section d'analyse en cours (cachée) -->
    <div class="analysis-progress-container" id="progressSection" style="display: none;">
        <div class="progress-header">
            <h2><i class="fas fa-spinner fa-spin mr-2"></i> Analyse en cours</h2>
            <p>L'intelligence artificielle analyse l'image de rétine...</p>
        </div>
        
        <div class="progress-content">
            <div class="ai-processing">
                <div class="ai-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="progress-info">
                    <h3>Modèle DR-Detection AI</h3>
                    <p>Détection des signes de rétinopathie diabétique</p>
                    
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-text" id="progressText">Initialisation...</div>
                    
                    <div class="processing-details">
                        <div class="detail-item">
                            <i class="fas fa-microscope"></i>
                            <span>Recherche de microanévrismes</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-tint"></i>
                            <span>Détection d'hémorragies</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-dot-circle"></i>
                            <span>Identification d'exsudats</span>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-chart-line"></i>
                            <span>Évaluation de sévérité</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section résultats (cachée) -->
    <div class="results-container" id="resultsSection" style="display: none;">
        <!-- Les résultats seront insérés ici dynamiquement -->
    </div>
</div>

<style>
/* ===== STYLES PAGE ANALYSE ===== */
.analysis-page {
    padding: 20px;
    background: #f5f7fa;
    min-height: calc(100vh - 70px);
}

/* En-tête patient */
.patient-info-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-top: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border-left: 4px solid #3b82f6;
}

.patient-avatar-large {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    font-weight: 700;
    flex-shrink: 0;
}

.patient-details-large h3 {
    font-size: 24px;
    color: #1e293b;
    margin: 0 0 10px 0;
}

.patient-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 14px;
}

.meta-item i {
    color: #3b82f6;
}

/* Étapes */
.analysis-steps {
    background: white;
    border-radius: 12px;
    padding: 30px;
    margin: 25px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.steps-container {
    display: flex;
    justify-content: space-between;
    position: relative;
}

.steps-container::before {
    content: '';
    position: absolute;
    top: 25px;
    left: 12.5%;
    right: 12.5%;
    height: 2px;
    background: #e2e8f0;
    z-index: 1;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    flex: 1;
    text-align: center;
}

.step-number {
    width: 50px;
    height: 50px;
    background: #e2e8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 700;
    color: #64748b;
    margin-bottom: 10px;
    border: 4px solid white;
}

.step.active .step-number {
    background: #3b82f6;
    color: white;
}

.step-content h4 {
    font-size: 16px;
    color: #1e293b;
    margin: 0 0 5px 0;
}

.step-content p {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.step-check {
    position: absolute;
    top: 13px;
    width: 24px;
    height: 24px;
    background: #10b981;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
    opacity: 0;
    transform: scale(0.5);
    transition: all 0.3s;
}

.step.completed .step-check {
    opacity: 1;
    transform: scale(1);
}

/* Formulaire */
.analysis-form-container, .analysis-progress-container, .results-container {
    background: white;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.form-header {
    text-align: center;
    margin-bottom: 30px;
}

.form-header h2 {
    font-size: 24px;
    color: #1e293b;
    margin-bottom: 10px;
}

.form-header p {
    color: #64748b;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.form-group label {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    font-weight: 500;
    color: #475569;
}

.eye-selection {
    display: flex;
    gap: 15px;
}

.eye-option input {
    display: none;
}

.eye-box {
    padding: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
    background: white;
}

.eye-box:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}

.eye-option input:checked + .eye-box {
    border-color: #3b82f6;
    background: #eff6ff;
    color: #3b82f6;
}

.eye-box i {
    font-size: 24px;
    display: block;
    margin-bottom: 10px;
}

.eye-box span {
    font-size: 14px;
    font-weight: 500;
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    transition: border-color 0.2s;
}

.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-text {
    display: block;
    margin-top: 5px;
    font-size: 12px;
    color: #94a3b8;
}

/* Zone d'upload */
.upload-area {
    border: 3px dashed #e2e8f0;
    border-radius: 12px;
    padding: 40px 20px;
    text-align: center;
    margin-bottom: 30px;
    background: #f8fafc;
    transition: all 0.3s;
}

.upload-area.drag-over {
    border-color: #3b82f6;
    background: #eff6ff;
}

.upload-icon {
    font-size: 48px;
    color: #94a3b8;
    margin-bottom: 15px;
}

.upload-area h3 {
    font-size: 18px;
    color: #1e293b;
    margin-bottom: 5px;
}

.upload-area p {
    color: #64748b;
    margin-bottom: 20px;
}

.file-info {
    margin-top: 15px;
    padding: 10px;
    background: #f1f5f9;
    border-radius: 6px;
    font-size: 14px;
    color: #475569;
}

/* Prévisualisation */
.image-preview-container {
    margin-bottom: 30px;
}

.image-preview-container h4 {
    margin-bottom: 15px;
    color: #475569;
}

.image-preview {
    max-width: 400px;
    max-height: 300px;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 15px;
    border: 2px solid #e2e8f0;
}

.image-preview img {
    width: 100%;
    height: auto;
    display: block;
}

/* Boutons */
.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 500;
    font-size: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-primary {
    background: #3b82f6;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-secondary {
    background: #e2e8f0;
    color: #475569;
}

.btn-secondary:hover {
    background: #cbd5e1;
}

/* Section d'analyse */
.ai-processing {
    display: flex;
    align-items: center;
    gap: 30px;
    text-align: center;
}

.ai-icon {
    font-size: 60px;
    color: #3b82f6;
}

.progress-info {
    flex: 1;
}

.progress-info h3 {
    font-size: 20px;
    color: #1e293b;
    margin-bottom: 5px;
}

.progress-info p {
    color: #64748b;
    margin-bottom: 20px;
}

.progress-bar {
    height: 8px;
    background: #e2e8f0;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 10px;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6);
    width: 0%;
    border-radius: 4px;
    transition: width 0.5s ease-in-out;
}

.progress-text {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 20px;
}

.processing-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 25px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    background: #f8fafc;
    border-radius: 6px;
    font-size: 14px;
    color: #475569;
}

.detail-item i {
    color: #3b82f6;
}

/* Responsive */
@media (max-width: 768px) {
    .steps-container {
        flex-direction: column;
        gap: 20px;
    }
    
    .steps-container::before {
        display: none;
    }
    
    .step {
        flex-direction: row;
        text-align: left;
        gap: 15px;
    }
    
    .step-number {
        margin-bottom: 0;
    }
    
    .ai-processing {
        flex-direction: column;
        text-align: center;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('analysisForm');
    const imageInput = document.getElementById('imageInput');
    const dropArea = document.getElementById('dropArea');
    const fileInfo = document.getElementById('fileInfo');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const uploadSection = document.getElementById('uploadSection');
    const progressSection = document.getElementById('progressSection');
    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');
    const resultsSection = document.getElementById('resultsSection');
    
    let currentImage = null;
    
    // Gestion du drag & drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight() {
        dropArea.classList.add('drag-over');
    }
    
    function unhighlight() {
        dropArea.classList.remove('drag-over');
    }
    
    dropArea.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles(files);
    }
    
    // Gestion de la sélection de fichier
    imageInput.addEventListener('change', function(e) {
        handleFiles(this.files);
    });
    
    function handleFiles(files) {
        if (files.length === 0) return;
        
        const file = files[0];
        
        // Validation
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Veuillez sélectionner une image (JPG, PNG, GIF)');
            return;
        }
        
        if (file.size > 10 * 1024 * 1024) {
            alert('L\'image ne doit pas dépasser 10MB');
            return;
        }
        
        // Afficher les infos du fichier
        fileInfo.innerHTML = `
            <i class="fas fa-file-image"></i>
            <strong>${file.name}</strong> (${formatFileSize(file.size)})
        `;
        
        // Aperçu
        const reader = new FileReader();
        reader.onload = function(e) {
            currentImage = e.target.result;
            imagePreview.innerHTML = `<img src="${currentImage}" alt="Aperçu">`;
            previewContainer.style.display = 'block';
            analyzeBtn.disabled = false;
        };
        reader.readAsDataURL(file);
        
        // Mettre à jour l'étape
        document.getElementById('step2').classList.add('active');
    }
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Effacer l'image
    window.clearImage = function() {
        imageInput.value = '';
        fileInfo.innerHTML = '';
        previewContainer.style.display = 'none';
        analyzeBtn.disabled = true;
        currentImage = null;
    };
    
    // Soumission du formulaire
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        if (!currentImage) {
            alert('Veuillez sélectionner une image');
            return;
        }
        
        // Afficher la section d'analyse
        uploadSection.style.display = 'none';
        progressSection.style.display = 'block';
        document.getElementById('step3').classList.add('active');
        
        // Simuler la progression
        simulateProgress();
        
        // Préparer les données
        const formData = new FormData(form);
        formData.append('image_data', currentImage.split(',')[1]); // Enlever le préfixe data:image
        
        try {
            // Envoyer à l'API Python
            const response = await fetch('/api/python/analyze', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                // Terminer la progression
                progressFill.style.width = '100%';
                progressText.textContent = 'Analyse terminée !';
                
                // Afficher les résultats
                setTimeout(() => {
                    showResults(result);
                }, 1000);
            } else {
                throw new Error(result.message || 'Erreur lors de l\'analyse');
            }
            
        } catch (error) {
            console.error('Erreur:', error);
            progressText.textContent = 'Erreur : ' + error.message;
            progressText.style.color = '#ef4444';
            
            // Bouton de réessai
            setTimeout(() => {
                progressSection.innerHTML += `
                    <div class="error-actions">
                        <button class="btn btn-primary" onclick="window.location.reload()">
                            <i class="fas fa-redo mr-2"></i> Réessayer
                        </button>
                    </div>
                `;
            }, 2000);
        }
    });
    
    function simulateProgress() {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress > 90) {
                progress = 90;
                clearInterval(interval);
            }
            progressFill.style.width = progress + '%';
            progressText.textContent = getProgressText(progress);
        }, 300);
    }
    
    function getProgressText(progress) {
        if (progress < 20) return 'Initialisation du modèle IA...';
        if (progress < 40) return 'Prétraitement de l\'image...';
        if (progress < 60) return 'Détection des vaisseaux sanguins...';
        if (progress < 80) return 'Analyse des lésions...';
        return 'Génération du rapport...';
    }
    
    function showResults(result) {
        progressSection.style.display = 'none';
        resultsSection.style.display = 'block';
        document.getElementById('step4').classList.add('active');
        
        const severityLabels = {
            '0': { label: 'Normal', class: 'success', icon: 'fa-check-circle' },
            '1': { label: 'Légère', class: 'info', icon: 'fa-info-circle' },
            '2': { label: 'Modérée', class: 'warning', icon: 'fa-exclamation-triangle' },
            '3': { label: 'Sévère', class: 'danger', icon: 'fa-exclamation-circle' },
            '4': { label: 'Proliférante', class: 'critical', icon: 'fa-radiation' }
        };
        
        const severity = result.results.severity_level;
        const severityInfo = severityLabels[severity] || severityLabels['0'];
        
        resultsSection.innerHTML = `
            <div class="results-header">
                <h2><i class="fas fa-chart-line mr-2"></i> Résultats de l'analyse</h2>
                <p>Analyse terminée le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</p>
            </div>
            
            <div class="severity-card severity-${severityInfo.class}">
                <div class="severity-icon">
                    <i class="fas ${severityInfo.icon}"></i>
                </div>
                <div class="severity-content">
                    <h3>Niveau de sévérité: ${severityInfo.label}</h3>
                    <div class="severity-score">
                        <div class="score-value">Confiance: ${Math.round(result.results.confidence_score * 100)}%</div>
                        <div class="score-bar">
                            <div class="score-fill" style="width: ${result.results.confidence_score * 100}%"></div>
                        </div>
                    </div>
                    <p class="severity-description">${result.results.recommendations || 'Aucune recommandation disponible'}</p>
                </div>
            </div>
            
            <div class="results-grid">
                <div class="result-card">
                    <h4><i class="fas fa-microscope mr-2"></i> Détails des lésions</h4>
                    <div class="lesions-list">
                        <div class="lesion-item ${result.results.microaneurysms_count > 0 ? 'present' : 'absent'}">
                            <span>Microanévrismes</span>
                            <span class="lesion-count">${result.results.microaneurysms_count || 0}</span>
                        </div>
                        <div class="lesion-item ${result.results.hemorrhages_count > 0 ? 'present' : 'absent'}">
                            <span>Hémorragies</span>
                            <span class="lesion-count">${result.results.hemorrhages_count || 0}</span>
                        </div>
                        <div class="lesion-item ${result.results.hard_exudates_present ? 'present' : 'absent'}">
                            <span>Exsudats durs</span>
                            <span class="lesion-status">${result.results.hard_exudates_present ? 'Présents' : 'Absents'}</span>
                        </div>
                        <div class="lesion-item ${result.results.soft_exudates_present ? 'present' : 'absent'}">
                            <span>Exsudats mous</span>
                            <span class="lesion-status">${result.results.soft_exudates_present ? 'Présents' : 'Absents'}</span>
                        </div>
                        <div class="lesion-item ${result.results.neovascularization_present ? 'present' : 'absent'}">
                            <span>Néovascularisation</span>
                            <span class="lesion-status">${result.results.neovascularization_present ? 'Détectée' : 'Non détectée'}</span>
                        </div>
                    </div>
                </div>
                
                <div class="result-card">
                    <h4><i class="fas fa-chart-pie mr-2"></i> Probabilités</h4>
                    <div class="probabilities">
                        ${Object.entries(result.results.probabilities || {}).map(([key, value]) => `
                            <div class="probability-item">
                                <span class="probability-label">${key.charAt(0).toUpperCase() + key.slice(1)}</span>
                                <div class="probability-bar">
                                    <div class="probability-fill" style="width: ${value * 100}%"></div>
                                </div>
                                <span class="probability-value">${Math.round(value * 100)}%</span>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </div>
            
            <div class="result-card full-width">
                <h4><i class="fas fa-file-medical-alt mr-2"></i> Recommandations</h4>
                <div class="recommendations">
                    <div class="recommendation-item">
                        <i class="fas fa-calendar-check"></i>
                        <div>
                            <h5>Suivi recommandé</h5>
                            <p>${getFollowupTime(severity)}</p>
                        </div>
                    </div>
                    <div class="recommendation-item">
                        <i class="fas fa-user-md"></i>
                        <div>
                            <h5>Action médicale</h5>
                            <p>${getMedicalAction(severity)}</p>
                        </div>
                    </div>
                    <div class="recommendation-item">
                        <i class="fas fa-capsules"></i>
                        <div>
                            <h5>Traitement</h5>
                            <p>${getTreatment(severity)}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button class="btn btn-secondary" onclick="window.print()">
                    <i class="fas fa-print mr-2"></i> Imprimer le rapport
                </button>
                <button class="btn btn-primary" onclick="saveAnalysis('${result.analysis_id}')">
                    <i class="fas fa-save mr-2"></i> Sauvegarder les résultats
                </button>
                <a href="/patients/${result.patient_id || '{{ $patient->id }}'}" class="btn btn-success">
                    <i class="fas fa-user mr-2"></i> Retour au dossier patient
                </a>
            </div>
        `;
        
        // Ajouter des styles pour les résultats
        addResultsStyles();
    }
    
    function getFollowupTime(severity) {
        const times = {
            '0': '12 mois',
            '1': '6-12 mois',
            '2': '3-6 mois',
            '3': '1 mois',
            '4': 'Immédiat'
        };
        return times[severity] || 'À déterminer';
    }
    
    function getMedicalAction(severity) {
        const actions = {
            '0': 'Surveillance standard',
            '1': 'Consultation de routine',
            '2': 'Consultation ophtalmologique',
            '3': 'Consultation urgente',
            '4': 'Traitement immédiat'
        };
        return actions[severity] || 'Évaluation médicale';
    }
    
    function getTreatment(severity) {
        const treatments = {
            '0': 'Aucun traitement nécessaire',
            '1': 'Contrôle glycémique renforcé',
            '2': 'Photocoagulation focale possible',
            '3': 'Photocoagulation panrétinienne',
            '4': 'Traitement laser et/ou injection anti-VEGF'
        };
        return treatments[severity] || 'À discuter avec le médecin';
    }
    
    function addResultsStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .severity-card {
                display: flex;
                align-items: center;
                gap: 20px;
                padding: 25px;
                border-radius: 12px;
                margin-bottom: 30px;
                border-left: 6px solid;
            }
            
            .severity-success {
                background: #d1fae5;
                border-color: #10b981;
            }
            
            .severity-info {
                background: #dbeafe;
                border-color: #3b82f6;
            }
            
            .severity-warning {
                background: #fef3c7;
                border-color: #f59e0b;
            }
            
            .severity-danger {
                background: #fee2e2;
                border-color: #ef4444;
            }
            
            .severity-critical {
                background: #fce7f3;
                border-color: #be185d;
            }
            
            .severity-icon {
                font-size: 48px;
            }
            
            .severity-success .severity-icon {
                color: #10b981;
            }
            
            .severity-info .severity-icon {
                color: #3b82f6;
            }
            
            .severity-warning .severity-icon {
                color: #f59e0b;
            }
            
            .severity-danger .severity-icon {
                color: #ef4444;
            }
            
            .severity-critical .severity-icon {
                color: #be185d;
            }
            
            .severity-content h3 {
                font-size: 20px;
                margin: 0 0 10px 0;
                color: #1e293b;
            }
            
            .severity-score {
                margin-bottom: 15px;
            }
            
            .score-value {
                font-size: 14px;
                color: #64748b;
                margin-bottom: 5px;
            }
            
            .score-bar {
                height: 6px;
                background: #e2e8f0;
                border-radius: 3px;
                overflow: hidden;
            }
            
            .score-fill {
                height: 100%;
                background: linear-gradient(90deg, #3b82f6, #8b5cf6);
                border-radius: 3px;
            }
            
            .severity-description {
                color: #475569;
                margin: 0;
            }
            
            .results-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 20px;
                margin-bottom: 20px;
            }
            
            .result-card {
                background: #f8fafc;
                border-radius: 10px;
                padding: 20px;
            }
            
            .result-card h4 {
                font-size: 16px;
                color: #475569;
                margin: 0 0 15px 0;
                display: flex;
                align-items: center;
            }
            
            .result-card.full-width {
                grid-column: 1 / -1;
            }
            
            .lesions-list {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            
            .lesion-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px;
                background: white;
                border-radius: 6px;
                border-left: 4px solid;
            }
            
            .lesion-item.present {
                border-left-color: #ef4444;
            }
            
            .lesion-item.absent {
                border-left-color: #10b981;
            }
            
            .lesion-count {
                background: #f1f5f9;
                padding: 4px 8px;
                border-radius: 4px;
                font-weight: 600;
                font-size: 12px;
            }
            
            .lesion-status {
                font-size: 12px;
                font-weight: 600;
                padding: 4px 8px;
                border-radius: 4px;
            }
            
            .lesion-item.present .lesion-status {
                background: #fee2e2;
                color: #dc2626;
            }
            
            .lesion-item.absent .lesion-status {
                background: #d1fae5;
                color: #065f46;
            }
            
            .probabilities {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }
            
            .probability-item {
                display: flex;
                align-items: center;
                gap: 15px;
            }
            
            .probability-label {
                width: 100px;
                font-size: 14px;
                color: #475569;
                text-transform: capitalize;
            }
            
            .probability-bar {
                flex: 1;
                height: 8px;
                background: #e2e8f0;
                border-radius: 4px;
                overflow: hidden;
            }
            
            .probability-fill {
                height: 100%;
                background: linear-gradient(90deg, #3b82f6, #8b5cf6);
                border-radius: 4px;
            }
            
            .probability-value {
                width: 40px;
                text-align: right;
                font-size: 14px;
                font-weight: 600;
                color: #1e293b;
            }
            
            .recommendations {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 20px;
            }
            
            .recommendation-item {
                display: flex;
                align-items: flex-start;
                gap: 15px;
                padding: 15px;
                background: white;
                border-radius: 8px;
                border: 1px solid #e2e8f0;
            }
            
            .recommendation-item i {
                font-size: 24px;
                color: #3b82f6;
                margin-top: 5px;
            }
            
            .recommendation-item h5 {
                font-size: 14px;
                color: #1e293b;
                margin: 0 0 5px 0;
            }
            
            .recommendation-item p {
                font-size: 13px;
                color: #64748b;
                margin: 0;
                line-height: 1.5;
            }
            
            .error-actions {
                text-align: center;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #e2e8f0;
            }
        `;
        document.head.appendChild(style);
    }
    
    window.saveAnalysis = async function(analysisId) {
        try {
            const response = await fetch('/api/save-analysis', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    analysis_id: analysisId,
                    patient_id: {{ $patient->id }}
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Analyse sauvegardée avec succès !');
            } else {
                alert('Erreur lors de la sauvegarde: ' + result.message);
            }
        } catch (error) {
            alert('Erreur de connexion: ' + error.message);
        }
    };
});
</script>
@endsection