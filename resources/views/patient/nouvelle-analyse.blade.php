{{-- nouvelle-analyse.blade.php --}}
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
                Nouveau Diagnostic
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
                        @if(isset($patient->hba1c_dernier))
                        <span class="meta-item">
                            <i class="fas fa-flask"></i> HbA1c: {{ $patient->hba1c_dernier }}%
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stepper -->
    <div class="stepper-container">
        <div class="stepper">
            <div class="step active completed" id="step1">
                <div class="step-indicator">
                    <span class="step-number">1</span>
                    <i class="fas fa-check step-check-icon"></i>
                </div>
                <div class="step-content">
                    <h4>Patient</h4>
                    <p>Sélectionné</p>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step" id="step2">
                <div class="step-indicator">
                    <span class="step-number">2</span>
                    <i class="fas fa-check step-check-icon"></i>
                </div>
                <div class="step-content">
                    <h4>Examen</h4>
                    <p>Œil & Image</p>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step" id="step3">
                <div class="step-indicator">
                    <span class="step-number">3</span>
                    <i class="fas fa-check step-check-icon"></i>
                </div>
                <div class="step-content">
                    <h4>Analyse</h4>
                    <p>Traitement</p>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step" id="step4">
                <div class="step-indicator">
                    <span class="step-number">4</span>
                    <i class="fas fa-check step-check-icon"></i>
                </div>
                <div class="step-content">
                    <h4>Résultats</h4>
                    <p>Rapport</p>
                </div>
            </div>
        </div>
    </div>

    <div class="analysis-layout">
        <!-- Colonne gauche -->
        <div class="left-panel">
            <!-- Carte Patient (informations uniquement, pas de sélecteur) -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user"></i>
                    <h2>Patient</h2>
                </div>
                <div class="card-body">
                    <div class="patient-info">
                        <div class="patient-avatar">
                            {{ strtoupper(substr($patient->prenom, 0, 1)) }}{{ strtoupper(substr($patient->nom, 0, 1)) }}
                        </div>
                        <div class="patient-details">
                            <h3>{{ $patient->prenom }} {{ $patient->nom }}</h3>
                            <div class="patient-meta">
                                <span class="meta-badge">{{ $patient->code_patient }}</span>
                                <span class="meta-badge">{{ \Carbon\Carbon::parse($patient->date_naissance)->age }} ans</span>
                                <span class="meta-badge">{{ $patient->type_diabete }}</span>
                            </div>
                            <div class="patient-stat">
                                <span class="stat-label">HbA1c</span>
                                <span class="stat-value">{{ $patient->hba1c_dernier ?? '--' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte Examen -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-eye"></i>
                    <h2>Examen</h2>
                </div>
                <div class="card-body">
                    <div class="eye-group">
                        <label>Œil à examiner</label>
                        <div class="eye-options">
                            <button class="eye-option" id="btnOD" onclick="selectEye('OD')">
                                <i class="fas fa-eye"></i>
                                <span>Œil Droit</span>
                                <small>OD</small>
                            </button>
                            <button class="eye-option" id="btnOG" onclick="selectEye('OG')">
                                <i class="fas fa-eye"></i>
                                <span>Œil Gauche</span>
                                <small>OG</small>
                            </button>
                        </div>
                    </div>

                    <div class="upload-group">
                        <label>Image du fond d'œil</label>
                        <div class="upload-zone" id="uploadZone">
                            <input type="file" id="imageInput" accept="image/*" style="display: none;">
                            <div id="uploadPlaceholder" class="upload-placeholder">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Cliquez ou glissez une image</p>
                                <span>JPG, PNG • Max 10MB</span>
                            </div>
                            <div id="imagePreviewArea" class="image-preview" style="display: none;">
                                <img id="previewImage" src="" alt="Aperçu">
                                <button class="btn-remove" onclick="removeImage()">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                <div class="preview-info">
                                    <span id="imageName"></span>
                                    <span id="imageSize"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="observations-group">
                        <label>Observations</label>
                        <textarea id="observations" rows="2" placeholder="Notes complémentaires..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne droite - Aperçu analyse -->
        <div class="right-panel">
            <div class="card analysis-card">
                <div class="card-header">
                    <i class="fas fa-chart-line"></i>
                    <h2>Analyse</h2>
                </div>
                <div class="card-body">
                    <div class="analysis-status" id="analysisStatus">
                        <div class="status-icon">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <div class="status-text">
                            <h3>Prêt pour l'analyse</h3>
                            <p>Sélectionnez l'œil et chargez une image</p>
                        </div>
                    </div>

                    <div class="checklist">
                        <div class="check-item valid" id="checkPatient">
                            <i class="fas fa-circle"></i>
                            <span>Patient sélectionné</span>
                        </div>
                        <div class="check-item" id="checkEye">
                            <i class="fas fa-circle"></i>
                            <span>Œil sélectionné</span>
                        </div>
                        <div class="check-item" id="checkImage">
                            <i class="fas fa-circle"></i>
                            <span>Image chargée</span>
                        </div>
                    </div>

                    <button class="btn-analyze" id="analyzeBtn" onclick="startAnalysis()" disabled>
                        <span class="btn-text"><i class="fas fa-play"></i> Démarrer l'analyse</span>
                        <span class="btn-loader" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> Analyse en cours...
                        </span>
                    </button>
                </div>
            </div>

            <!-- Résumé de l'analyse -->
            <div class="card summary-card" id="summaryCard" style="display: block;">
                <div class="card-header">
                    <i class="fas fa-file-alt"></i>
                    <h2>Récapitulatif</h2>
                </div>
                <div class="card-body">
                    <div class="summary-item">
                        <span class="summary-label">Patient</span>
                        <span class="summary-value">{{ $patient->prenom }} {{ $patient->nom }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Œil</span>
                        <span class="summary-value" id="summaryEye">-</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Image</span>
                        <span class="summary-value" id="summaryImage">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== VARIABLES THEME ===== */
:root {
    --bg-primary: #f0f2f5;
    --bg-secondary: #ffffff;
    --bg-card: #ffffff;
    --bg-card-header: #ffffff;
    --bg-card-body: #ffffff;
    --bg-stepper: #ffffff;
    --bg-check: #f7fafc;
    --bg-upload: #f7fafc;
    --bg-upload-hover: #eff6ff;
    --bg-summary: #f7fafc;
    --bg-patient-info: linear-gradient(135deg, #1a56db 0%, #1e40af 100%);
    --bg-patient-card: white;
    --bg-meta-item: #f7fafc;
    --bg-eye-option: #f7fafc;
    --bg-textarea: white;
    --text-primary: #1a202c;
    --text-secondary: #4a5568;
    --text-muted: #718096;
    --text-dark: #1a202c;
    --text-white: #ffffff;
    --border-color: #e2e8f0;
    --border-dashed: #cbd5e0;
    --shadow-color: rgba(0,0,0,0.08);
    --step-inactive: #e2e8f0;
    --step-inactive-text: #718096;
    --step-completed: #10b981;
    --step-active: #1a56db;
    --gradient-primary: linear-gradient(135deg, #1a56db 0%, #1e40af 100%);
    --gradient-hover: linear-gradient(135deg, #1e40af 0%, #1a56db 100%);
    --btn-primary: #1a56db;
    --btn-hover: #1e40af;
    --check-valid: #10b981;
    --check-invalid: #cbd5e0;
    --patient-gradient: linear-gradient(135deg, #1a56db 0%, #1e40af 100%);
    --patient-text: #ffffff;
    --input-border: #e2e8f0;
    --input-focus: #1a56db;
    --placeholder-icon: #a0aec0;
    --remove-btn: rgba(0,0,0,0.6);
    --remove-btn-hover: #ef4444;
    --summary-bg: #f7fafc;
    --summary-border: #e2e8f0;
}

/* ===== MODE SOMBRE ===== */
body.dark-mode {
    --bg-primary: #0f172a;
    --bg-secondary: #1e293b;
    --bg-card: #1e293b;
    --bg-card-header: #1e293b;
    --bg-card-body: #1e293b;
    --bg-stepper: #1e293b;
    --bg-check: #2d3748;
    --bg-upload: #2d3748;
    --bg-upload-hover: #334155;
    --bg-summary: #2d3748;
    --bg-patient-info: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    --bg-patient-card: #1e293b;
    --bg-meta-item: #2d3748;
    --bg-eye-option: #2d3748;
    --bg-textarea: #2d3748;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --text-muted: #94a3b8;
    --text-dark: #f1f5f9;
    --text-white: #f1f5f9;
    --border-color: #334155;
    --border-dashed: #475569;
    --shadow-color: rgba(0,0,0,0.3);
    --step-inactive: #334155;
    --step-inactive-text: #94a3b8;
    --step-completed: #34d399;
    --step-active: #3b82f6;
    --gradient-primary: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    --gradient-hover: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    --btn-primary: #3b82f6;
    --btn-hover: #60a5fa;
    --check-valid: #34d399;
    --check-invalid: #475569;
    --patient-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    --patient-text: #ffffff;
    --input-border: #334155;
    --input-focus: #3b82f6;
    --placeholder-icon: #475569;
    --remove-btn: rgba(0,0,0,0.8);
    --remove-btn-hover: #ef4444;
    --summary-bg: #2d3748;
    --summary-border: #334155;
}

/* ===== STYLES PRINCIPAUX ===== */
.analysis-page {
    padding: 24px;
    background: var(--bg-primary);
    min-height: calc(100vh - 70px);
    transition: all 0.3s ease;
}

.page-header {
    margin-bottom: 24px;
}

.page-title {
    font-size: 26px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 4px 0;
    transition: color 0.3s ease;
}

.page-title i {
    color: var(--step-active);
}

.page-description {
    color: var(--text-muted);
    font-size: 14px;
    transition: color 0.3s ease;
}

/* Carte info patient */
.patient-info-card {
    background: var(--bg-secondary);
    border-radius: 16px;
    padding: 20px 24px;
    margin-top: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 1px 3px var(--shadow-color);
    border-left: 4px solid var(--step-active);
    transition: all 0.3s ease;
}

.patient-avatar-large {
    width: 70px;
    height: 70px;
    background: var(--patient-gradient);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 700;
    flex-shrink: 0;
    transition: background 0.3s ease;
}

.patient-details-large h3 {
    font-size: 22px;
    color: var(--text-primary);
    margin: 0 0 8px 0;
    transition: color 0.3s ease;
}

.patient-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text-secondary);
    font-size: 13px;
    background: var(--bg-meta-item);
    padding: 4px 12px;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.meta-item i {
    color: var(--step-active);
    transition: color 0.3s ease;
}

/* Stepper */
.stepper-container {
    background: var(--bg-stepper);
    border-radius: 16px;
    padding: 20px 32px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px var(--shadow-color);
    transition: all 0.3s ease;
}

.stepper {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.step {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
}

.step-line {
    flex: 1;
    height: 2px;
    background: var(--border-color);
    transition: background 0.3s ease;
}

.step-indicator {
    position: relative;
    width: 44px;
    height: 44px;
}

.step-number {
    width: 44px;
    height: 44px;
    background: var(--step-inactive);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
    color: var(--step-inactive-text);
    transition: all 0.3s ease;
}

.step-check-icon {
    position: absolute;
    top: -4px;
    right: -4px;
    width: 20px;
    height: 20px;
    background: var(--step-completed);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    color: white;
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.3s ease;
}

.step.completed .step-number {
    background: var(--step-completed);
    color: white;
}

.step.completed .step-check-icon {
    opacity: 1;
    transform: scale(1);
}

.step.active .step-number {
    background: var(--step-active);
    color: white;
    box-shadow: 0 0 0 4px rgba(26, 86, 219, 0.2);
}

.step-content h4 {
    font-size: 14px;
    font-weight: 600;
    margin: 0;
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.step-content p {
    font-size: 11px;
    color: var(--text-muted);
    margin: 2px 0 0;
    transition: color 0.3s ease;
}

/* Layout */
.analysis-layout {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 24px;
}

/* Cartes */
.card {
    background: var(--bg-card);
    border-radius: 20px;
    box-shadow: 0 1px 3px var(--shadow-color);
    overflow: hidden;
    margin-bottom: 24px;
    transition: all 0.3s ease;
}

.card-header {
    padding: 18px 24px;
    background: var(--bg-card-header);
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.card-header i {
    font-size: 20px;
    color: var(--step-active);
    transition: color 0.3s ease;
}

.card-header h2 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
    transition: color 0.3s ease;
}

.card-body {
    padding: 24px;
    background: var(--bg-card-body);
    transition: background 0.3s ease;
}

/* Info patient dans la carte */
.patient-info {
    background: var(--patient-gradient);
    border-radius: 16px;
    padding: 20px;
    color: var(--patient-text);
    display: flex;
    gap: 16px;
    transition: background 0.3s ease;
}

.patient-avatar {
    width: 65px;
    height: 65px;
    background: rgba(255,255,255,0.2);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: 700;
    color: white;
}

.patient-details {
    flex: 1;
}

.patient-details h3 {
    font-size: 18px;
    font-weight: 600;
    margin: 0 0 8px 0;
    color: white;
}

.patient-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 12px;
}

.meta-badge {
    padding: 4px 10px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    color: white;
}

.patient-stat {
    display: flex;
    gap: 12px;
}

.stat-label {
    font-size: 11px;
    opacity: 0.8;
    color: rgba(255,255,255,0.8);
}

.stat-value {
    font-size: 14px;
    font-weight: 600;
    color: white;
}

/* Œil */
.eye-group {
    margin-bottom: 24px;
}

.eye-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 12px;
    transition: color 0.3s ease;
}

.eye-options {
    display: flex;
    gap: 12px;
}

.eye-option {
    flex: 1;
    padding: 16px;
    background: var(--bg-eye-option);
    border: 2px solid var(--border-color);
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
}

.eye-option i {
    font-size: 28px;
    color: var(--text-muted);
    margin-bottom: 6px;
    display: block;
    transition: color 0.3s ease;
}

.eye-option span {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
    display: block;
    transition: color 0.3s ease;
}

.eye-option small {
    font-size: 11px;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

.eye-option.selected {
    background: var(--gradient-primary);
    border-color: var(--step-active);
}

.eye-option.selected i,
.eye-option.selected span,
.eye-option.selected small {
    color: white;
}

/* Upload */
.upload-group {
    margin-bottom: 24px;
}

.upload-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 12px;
    transition: color 0.3s ease;
}

.upload-zone {
    border: 2px dashed var(--border-dashed);
    border-radius: 16px;
    background: var(--bg-upload);
    cursor: pointer;
    transition: all 0.3s ease;
}

.upload-zone:hover {
    border-color: var(--step-active);
    background: var(--bg-upload-hover);
}

.upload-placeholder {
    padding: 32px;
    text-align: center;
}

.upload-placeholder i {
    font-size: 42px;
    color: var(--placeholder-icon);
    margin-bottom: 12px;
    transition: color 0.3s ease;
}

.upload-placeholder p {
    color: var(--text-secondary);
    margin-bottom: 6px;
    transition: color 0.3s ease;
}

.upload-placeholder span {
    font-size: 12px;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

.image-preview {
    position: relative;
    padding: 16px;
}

.image-preview img {
    width: 100%;
    max-height: 180px;
    object-fit: contain;
    border-radius: 12px;
}

.btn-remove {
    position: absolute;
    top: 24px;
    right: 24px;
    width: 32px;
    height: 32px;
    background: var(--remove-btn);
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s ease;
}

.btn-remove:hover {
    background: var(--remove-btn-hover);
}

.preview-info {
    margin-top: 12px;
    text-align: center;
    font-size: 12px;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

.preview-info span {
    margin: 0 6px;
}

/* Observations */
.observations-group textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid var(--input-border);
    border-radius: 12px;
    font-size: 14px;
    font-family: inherit;
    resize: vertical;
    background: var(--bg-textarea);
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.observations-group textarea:focus {
    outline: none;
    border-color: var(--input-focus);
}

.observations-group textarea::placeholder {
    color: var(--text-muted);
}

/* Analyse */
.analysis-card .card-body {
    text-align: center;
}

.analysis-status {
    text-align: center;
    margin-bottom: 24px;
}

.status-icon i {
    font-size: 48px;
    color: var(--placeholder-icon);
    transition: color 0.3s ease;
}

.status-text h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 12px 0 4px;
    transition: color 0.3s ease;
}

.status-text p {
    font-size: 13px;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

/* Checklist */
.checklist {
    background: var(--bg-check);
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 24px;
    text-align: left;
    transition: background 0.3s ease;
}

.check-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    font-size: 14px;
    color: var(--text-muted);
    border-bottom: 1px solid var(--border-color);
    transition: all 0.3s ease;
}

.check-item:last-child {
    border-bottom: none;
}

.check-item i {
    font-size: 12px;
    color: var(--check-invalid);
    transition: color 0.3s ease;
}

.check-item.valid i {
    color: var(--check-valid);
}

.check-item.valid span {
    color: var(--text-primary);
    font-weight: 500;
}

/* Bouton analyse */
.btn-analyze {
    width: 100%;
    padding: 14px;
    background: var(--gradient-primary);
    border: none;
    border-radius: 40px;
    color: white;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-analyze:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(26, 86, 219, 0.3);
}

.btn-analyze:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

/* Résumé */
.summary-card {
    background: var(--summary-bg);
    transition: background 0.3s ease;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid var(--summary-border);
    transition: border-color 0.3s ease;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-label {
    font-size: 13px;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

.summary-value {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
    transition: color 0.3s ease;
}

/* Responsive */
@media (max-width: 900px) {
    .analysis-layout {
        grid-template-columns: 1fr;
    }
    
    .analysis-page {
        padding: 16px;
    }
    
    .stepper {
        flex-direction: column;
        gap: 12px;
    }
    
    .step {
        width: 100%;
    }
    
    .step-line {
        display: none;
    }
    
    .stepper-container {
        padding: 16px 20px;
    }
}

@media (max-width: 600px) {
    .patient-info-card {
        flex-direction: column;
        text-align: center;
    }
    
    .patient-meta {
        justify-content: center;
    }
    
    .patient-info {
        flex-direction: column;
        text-align: center;
    }
    
    .patient-avatar {
        margin: 0 auto;
    }
}
</style>

<script>
// ===== VARIABLES =====
let selectedEye = null;
let selectedFile = null;
let patientId = '{{ $patient->id }}';

// ===== GESTION DE L'ŒIL =====
function selectEye(eye) {
    selectedEye = eye;
    
    document.getElementById('btnOD').classList.remove('selected');
    document.getElementById('btnOG').classList.remove('selected');
    document.getElementById(`btn${eye}`).classList.add('selected');
    
    document.getElementById('checkEye').classList.add('valid');
    document.getElementById('summaryEye').textContent = eye === 'OD' ? 'Œil Droit' : 'Œil Gauche';
    
    updateStep(2, selectedEye !== null && selectedFile !== null);
    checkReady();
}

// ===== GESTION DE L'IMAGE =====
const uploadZone = document.getElementById('uploadZone');
const imageInput = document.getElementById('imageInput');

uploadZone.addEventListener('click', () => imageInput.click());

uploadZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadZone.style.borderColor = getComputedStyle(document.documentElement).getPropertyValue('--step-active').trim() || '#1a56db';
    uploadZone.style.background = getComputedStyle(document.documentElement).getPropertyValue('--bg-upload-hover').trim() || '#eff6ff';
});

uploadZone.addEventListener('dragleave', () => {
    uploadZone.style.borderColor = getComputedStyle(document.documentElement).getPropertyValue('--border-dashed').trim() || '#cbd5e0';
    uploadZone.style.background = getComputedStyle(document.documentElement).getPropertyValue('--bg-upload').trim() || '#f7fafc';
});

uploadZone.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadZone.style.borderColor = getComputedStyle(document.documentElement).getPropertyValue('--border-dashed').trim() || '#cbd5e0';
    uploadZone.style.background = getComputedStyle(document.documentElement).getPropertyValue('--bg-upload').trim() || '#f7fafc';
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) handleImage(file);
});

imageInput.addEventListener('change', (e) => {
    if (e.target.files[0]) handleImage(e.target.files[0]);
});

function handleImage(file) {
    if (!file.type.startsWith('image/')) {
        alert('Veuillez sélectionner une image valide');
        return;
    }
    
    if (file.size > 10 * 1024 * 1024) {
        alert('L\'image ne doit pas dépasser 10MB');
        return;
    }
    
    selectedFile = file;
    
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('previewImage').src = e.target.result;
        document.getElementById('uploadPlaceholder').style.display = 'none';
        document.getElementById('imagePreviewArea').style.display = 'block';
        document.getElementById('imageName').textContent = file.name;
        document.getElementById('imageSize').textContent = formatSize(file.size);
    };
    reader.readAsDataURL(file);
    
    document.getElementById('checkImage').classList.add('valid');
    document.getElementById('summaryImage').textContent = file.name.substring(0, 30) + (file.name.length > 30 ? '...' : '');
    
    updateStep(2, selectedEye !== null && selectedFile !== null);
    checkReady();
}

function removeImage() {
    selectedFile = null;
    imageInput.value = '';
    document.getElementById('uploadPlaceholder').style.display = 'block';
    document.getElementById('imagePreviewArea').style.display = 'none';
    document.getElementById('checkImage').classList.remove('valid');
    document.getElementById('summaryImage').textContent = '-';
    
    updateStep(2, selectedEye !== null && selectedFile !== null);
    checkReady();
}

function formatSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
}

// ===== GESTION DES ÉTAPES =====
function updateStep(step, completed) {
    const stepEl = document.getElementById(`step${step}`);
    if (completed) {
        stepEl.classList.add('completed');
    } else {
        stepEl.classList.remove('completed');
    }
}

function checkReady() {
    const btn = document.getElementById('analyzeBtn');
    const statusDiv = document.getElementById('analysisStatus');
    
    if (selectedEye && selectedFile) {
        btn.disabled = false;
        statusDiv.innerHTML = `
            <div class="status-icon">
                <i class="fas fa-check-circle" style="color: var(--check-valid, #10b981);"></i>
            </div>
            <div class="status-text">
                <h3>Prêt pour l'analyse</h3>
                <p>Cliquez sur "Démarrer l'analyse"</p>
            </div>
        `;
    } else {
        btn.disabled = true;
    }
}

// ===== LANCEMENT DE L'ANALYSE =====
function startAnalysis() {
    if (!selectedEye || !selectedFile) {
        alert('Veuillez sélectionner l\'œil et charger une image');
        return;
    }
    
    const btn = document.getElementById('analyzeBtn');
    const btnText = btn.querySelector('.btn-text');
    const btnLoader = btn.querySelector('.btn-loader');
    
    btnText.style.display = 'none';
    btnLoader.style.display = 'inline-flex';
    btn.disabled = true;
    
    document.getElementById('step2').classList.remove('active');
    document.getElementById('step3').classList.add('active');
    
    const formData = new FormData();
    formData.append('patient_id', patientId);
    formData.append('oeil', selectedEye);
    formData.append('analysis_type', 'standard');
    formData.append('image', selectedFile);
    formData.append('observations', document.getElementById('observations').value);
    
    fetch('/eye-analysis/store', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/eye-analysis/results/' + data.analysis_id;
        } else {
            alert('Erreur: ' + data.message);
            btnText.style.display = 'inline-flex';
            btnLoader.style.display = 'none';
            btn.disabled = false;
            document.getElementById('step3').classList.remove('active');
            document.getElementById('step2').classList.add('active');
        }
    })
    .catch(error => {
        alert('Erreur: ' + error);
        btnText.style.display = 'inline-flex';
        btnLoader.style.display = 'none';
        btn.disabled = false;
        document.getElementById('step3').classList.remove('active');
        document.getElementById('step2').classList.add('active');
    });
}
</script>
@endsection