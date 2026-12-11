@extends('layouts.dashboard')

@section('title', 'Résultats de l\'analyse - LumiEyes')

@section('content')
<div class="results-page">
    <div class="report-container">
        
        @if(isset($analysis) && $analysis)
        <!-- En-tête du rapport -->
        <div class="report-header">
            <div class="header-left">
                <div class="hospital-logo">
                    <i class="fas fa-eye"></i>
                    <span>LumiEyes</span>
                </div>
                <div class="hospital-info">
                    <h2>Rapport d'Analyse Ophtalmologique</h2>
                    <p>Système de Diagnostic Assisté</p>
                </div>
            </div>
            <div class="header-right">
                <div class="report-meta">
                    <div class="meta-item">
                        <label>N° Analyse:</label>
                        <span>#{{ str_pad($analysis->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="meta-item">
                        <label>Date:</label>
                        <span>{{ $analysis->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations Patient -->
        <div class="report-section patient-section">
            <div class="section-title">
                <i class="fas fa-user-circle"></i>
                <h3>Informations Patient</h3>
            </div>
            <div class="patient-grid">
                <div class="patient-field">
                    <label>Nom complet</label>
                    <p><strong>{{ $analysis->eyeImage->patient->nom ?? 'N/A' }} {{ $analysis->eyeImage->patient->prenom ?? 'N/A' }}</strong></p>
                </div>
                <div class="patient-field">
                    <label>Code patient</label>
                    <p><span class="code-badge">{{ $analysis->eyeImage->patient->code_patient ?? 'PAT' . str_pad($analysis->eyeImage->patient_id, 4, '0', STR_PAD_LEFT) }}</span></p>
                </div>
                <div class="patient-field">
                    <label>Âge</label>
                    <p>{{ \Carbon\Carbon::parse($analysis->eyeImage->patient->date_naissance)->age }} ans</p>
                </div>
                <div class="patient-field">
                    <label>Type de diabète</label>
                    <p>{{ $analysis->eyeImage->patient->type_diabete ?? 'Non spécifié' }}</p>
                </div>
            </div>
        </div>

        <!-- Résultat de l'analyse -->
        <div class="report-section diagnosis-section">
            <div class="section-title">
                <i class="fas fa-stethoscope"></i>
                <h3>Diagnostic</h3>
            </div>
            
            @php
                $severityClass = match($analysis->grade_retinopathie) {
                    'R0' => 'normal',
                    'R1' => 'mild',
                    'R2' => 'moderate',
                    'R3' => 'severe',
                    'R4' => 'proliferative',
                    default => 'unknown'
                };
                
                $severityLabel = match($analysis->grade_retinopathie) {
                    'R0' => 'Normal',
                    'R1' => 'Rétinopathie diabétique légère (Grade 1)',
                    'R2' => 'Rétinopathie diabétique modérée (Grade 2)',
                    'R3' => 'Rétinopathie diabétique sévère (Grade 3)',
                    'R4' => 'Rétinopathie diabétique proliférante (Grade 4)',
                    default => 'Non classifié'
                };
                
                $severityColor = match($analysis->grade_retinopathie) {
                    'R0' => 'var(--success)',
                    'R1' => 'var(--warning)',
                    'R2' => 'var(--danger)',
                    'R3' => 'var(--danger)',
                    'R4' => 'var(--critical)',
                    default => 'var(--gray-600)'
                };
            @endphp

            <div class="diagnosis-card" style="border-left-color: {{ $severityColor }}">
                <div class="diagnosis-grade">
                    <span class="grade-label">Grade</span>
                    <span class="grade-value" style="background: {{ $severityColor }}">{{ $analysis->grade_retinopathie }}</span>
                </div>
                <div class="diagnosis-label">
                    <h4>{{ $severityLabel }}</h4>
                    <div class="confidence-indicator">
                        <span class="confidence-label">Niveau de confiance:</span>
                        <div class="confidence-bar">
                            <div class="confidence-fill" style="width: {{ $analysis->confiance_prediction * 100 }}%"></div>
                        </div>
                        <span class="confidence-value">{{ round($analysis->confiance_prediction * 100) }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Probabilités détaillées -->
        <div class="report-section probabilities-section">
            <div class="section-title">
                <i class="fas fa-chart-line"></i>
                <h3>Probabilités par stade</h3>
            </div>
            <div class="probabilities-grid">
                <div class="prob-item">
                    <div class="prob-header">
                        <span class="prob-name">Normal (R0)</span>
                        <span class="prob-value">{{ round($analysis->probabilite_normale * 100) }}%</span>
                    </div>
                    <div class="prob-bar"><div class="prob-fill" style="width: {{ $analysis->probabilite_normale * 100 }}%"></div></div>
                </div>
                <div class="prob-item">
                    <div class="prob-header">
                        <span class="prob-name">Léger (R1)</span>
                        <span class="prob-value">{{ round($analysis->probabilite_legere * 100) }}%</span>
                    </div>
                    <div class="prob-bar"><div class="prob-fill" style="width: {{ $analysis->probabilite_legere * 100 }}%"></div></div>
                </div>
                <div class="prob-item">
                    <div class="prob-header">
                        <span class="prob-name">Modéré (R2)</span>
                        <span class="prob-value">{{ round($analysis->probabilite_moderee * 100) }}%</span>
                    </div>
                    <div class="prob-bar"><div class="prob-fill" style="width: {{ $analysis->probabilite_moderee * 100 }}%"></div></div>
                </div>
                <div class="prob-item">
                    <div class="prob-header">
                        <span class="prob-name">Sévère (R3)</span>
                        <span class="prob-value">{{ round($analysis->probabilite_severe * 100) }}%</span>
                    </div>
                    <div class="prob-bar"><div class="prob-fill" style="width: {{ $analysis->probabilite_severe * 100 }}%"></div></div>
                </div>
                <div class="prob-item">
                    <div class="prob-header">
                        <span class="prob-name">Proliférant (R4)</span>
                        <span class="prob-value">{{ round($analysis->probabilite_proliferante * 100) }}%</span>
                    </div>
                    <div class="prob-bar"><div class="prob-fill" style="width: {{ $analysis->probabilite_proliferante * 100 }}%"></div></div>
                </div>
            </div>
        </div>

        <!-- Lésions détectées -->
        <div class="report-section lesions-section">
            <div class="section-title">
                <i class="fas fa-microscope"></i>
                <h3>Lésions détectées</h3>
            </div>
            <div class="lesions-grid">
                <div class="lesion-card {{ $analysis->presence_microanevrismes ? 'positive' : 'negative' }}">
                    <i class="fas fa-dot-circle"></i>
                    <div class="lesion-info">
                        <h4>Microanévrismes</h4>
                        <p>{{ $analysis->presence_microanevrismes ? 'Détectés' : 'Non détectés' }}</p>
                    </div>
                    <span class="status-badge">{{ $analysis->presence_microanevrismes ? 'Présent' : 'Absent' }}</span>
                </div>
                <div class="lesion-card {{ $analysis->presence_hemorragies ? 'positive' : 'negative' }}">
                    <i class="fas fa-tint"></i>
                    <div class="lesion-info">
                        <h4>Hémorragies</h4>
                        <p>{{ $analysis->presence_hemorragies ? 'Présentes' : 'Absentes' }}</p>
                    </div>
                    <span class="status-badge">{{ $analysis->presence_hemorragies ? 'Présent' : 'Absent' }}</span>
                </div>
                <div class="lesion-card {{ $analysis->presence_exsudats ? 'positive' : 'negative' }}">
                    <i class="fas fa-circle"></i>
                    <div class="lesion-info">
                        <h4>Exsudats</h4>
                        <p>{{ $analysis->presence_exsudats ? 'Présents' : 'Absents' }}</p>
                    </div>
                    <span class="status-badge">{{ $analysis->presence_exsudats ? 'Présent' : 'Absent' }}</span>
                </div>
                <div class="lesion-card {{ $analysis->presence_neovascularisation ? 'positive' : 'negative' }}">
                    <i class="fas fa-code-branch"></i>
                    <div class="lesion-info">
                        <h4>Néovascularisation</h4>
                        <p>{{ $analysis->presence_neovascularisation ? 'Détectée' : 'Non détectée' }}</p>
                    </div>
                    <span class="status-badge">{{ $analysis->presence_neovascularisation ? 'Présent' : 'Absent' }}</span>
                </div>
                <div class="lesion-card {{ $analysis->presence_macular_edema ? 'positive' : 'negative' }}">
                    <i class="fas fa-eye"></i>
                    <div class="lesion-info">
                        <h4>Œdème maculaire</h4>
                        <p>{{ $analysis->presence_macular_edema ? 'Présent' : 'Absent' }}</p>
                    </div>
                    <span class="status-badge">{{ $analysis->presence_macular_edema ? 'Présent' : 'Absent' }}</span>
                </div>
            </div>
        </div>

        <!-- Recommandations -->
        <div class="report-section recommendations-section">
            <div class="section-title">
                <i class="fas fa-prescription-bottle"></i>
                <h3>Recommandations</h3>
            </div>
            <div class="recommendation-box">
                <i class="fas fa-quote-left"></i>
                <p>{{ $analysis->recommendations ?: 'Consultation médicale recommandée.' }}</p>
            </div>
        </div>

        <!-- Informations techniques -->
        <div class="report-section technical-section">
            <div class="section-title">
                <i class="fas fa-microchip"></i>
                <h3>Informations techniques</h3>
            </div>
            <div class="technical-grid">
                <div class="tech-item">
                    <label>Modèle</label>
                    <p>{{ $analysis->model_version }}</p>
                </div>
                <div class="tech-item">
                    <label>Œil analysé</label>
                    <p>{{ $analysis->eyeImage->oeil == 'OD' ? 'Droit (OD)' : 'Gauche (OG)' }}</p>
                </div>
                <div class="tech-item">
                    <label>Temps traitement</label>
                    <p>{{ $analysis->temps_traitement_ms }} ms</p>
                </div>
                <div class="tech-item">
                    <label>Score confiance</label>
                    <p>{{ round($analysis->confiance_prediction * 100) }}%</p>
                </div>
            </div>
        </div>

        <!-- Pied de page / Actions -->
        <div class="report-footer">
            <div class="signature-area">
                <div class="signature-line">
                    <p>Rapport généré automatiquement par LumiEyes</p>
                    <p class="disclaimer">Ce rapport est une aide au diagnostic. La validation médicale reste obligatoire.</p>
                </div>
            </div>
            <div class="action-buttons">
                @php
                    // Vérifier si un rapport existe déjà pour ce patient
                    $existingRapport = null;
                    try {
                        $existingRapport = \App\Models\Rapport::where('patient_id', $analysis->eyeImage->patient_id)->first();
                    } catch (\Exception $e) {
                        $existingRapport = null;
                    }
                @endphp

                @if($existingRapport)
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> 
                        Rapport déjà sauvegardé pour ce patient
                        <a href="{{ route('rapports.show', $existingRapport->id) }}" class="btn-view-rapport">
                            <i class="fas fa-eye"></i> Voir le rapport
                        </a>
                    </div>
                @else
                    <button onclick="saveToRapport()" class="btn-save" id="saveRapportBtn">
                        <i class="fas fa-save"></i> Sauvegarder dans les rapports
                    </button>
                @endif
                <a href="{{ route('patients.show', $analysis->eyeImage->patient_id) }}" class="btn-back">
                    <i class="fas fa-folder-open"></i> Dossier patient
                </a>
                @if($existingRapport)
                    <a href="{{ route('rapports.index') }}" class="btn-rapports">
                        <i class="fas fa-file-medical-alt"></i> Voir tous les rapports
                    </a>
                @endif
            </div>
        </div>

        @else
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            Aucune analyse trouvée.
        </div>
        @endif
    </div>
</div>

<style>
/* ===== VARIABLES POUR MODE SOMBRE ===== */
:root {
    --primary: #1a56db;
    --primary-dark: #1e40af;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --critical: #991b1b;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-600: #6b7280;
    --gray-800: #1f2937;
    --white: #ffffff;
    --black: #111827;
    --border: #e2e8f0;
    --card-bg: #ffffff;
}

/* Mode sombre */
.dark-mode {
    --gray-50: #1f2937;
    --gray-100: #111827;
    --gray-200: #374151;
    --gray-600: #9ca3af;
    --gray-800: #f9fafb;
    --white: #1f2937;
    --black: #f9fafb;
    --border: #374151;
    --card-bg: #1f2937;
}

/* Styles de base */
.results-page {
    padding: 24px;
    background: var(--gray-100);
    min-height: calc(100vh - 70px);
}

.report-container {
    max-width: 1200px;
    margin: 0 auto;
    background: var(--card-bg);
    border-radius: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    overflow: hidden;
}

/* En-tête */
.report-header {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    padding: 30px 40px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.hospital-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 24px;
    font-weight: 700;
    color: white;
}

.hospital-logo i {
    font-size: 36px;
}

.hospital-info h2 {
    margin: 0 0 5px;
    font-size: 20px;
    color: white;
}

.hospital-info p {
    margin: 0;
    opacity: 0.85;
    font-size: 13px;
    color: white;
}

.report-meta {
    background: rgba(255,255,255,0.15);
    padding: 12px 20px;
    border-radius: 12px;
}

.meta-item {
    display: flex;
    gap: 10px;
    font-size: 13px;
    color: white;
}

.meta-item label {
    font-weight: 600;
    opacity: 0.8;
}

/* Sections */
.report-section {
    padding: 25px 40px;
    border-bottom: 1px solid var(--border);
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.section-title i {
    font-size: 24px;
    color: var(--primary);
}

.section-title h3 {
    margin: 0;
    font-size: 18px;
    color: var(--gray-800);
}

/* Patient grid */
.patient-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.patient-field {
    background: var(--gray-50);
    padding: 12px 15px;
    border-radius: 10px;
}

.patient-field label {
    display: block;
    font-size: 11px;
    color: var(--gray-600);
    text-transform: uppercase;
    margin-bottom: 5px;
}

.patient-field p {
    margin: 0;
    font-size: 14px;
    font-weight: 500;
    color: var(--gray-800);
}

.code-badge {
    background: var(--primary);
    color: white;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
}

/* Diagnostic card */
.diagnosis-card {
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 20px;
    background: var(--gray-50);
    border-radius: 12px;
    border-left: 6px solid;
}

.diagnosis-grade {
    text-align: center;
}

.grade-label {
    font-size: 12px;
    color: var(--gray-600);
    text-transform: uppercase;
}

.grade-value {
    display: inline-block;
    font-size: 42px;
    font-weight: 800;
    color: white;
    padding: 8px 20px;
    border-radius: 12px;
    margin-top: 5px;
}

.diagnosis-label h4 {
    margin: 0 0 10px;
    font-size: 20px;
    color: var(--gray-800);
}

.confidence-indicator {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.confidence-label {
    font-size: 13px;
    color: var(--gray-600);
}

.confidence-bar {
    flex: 1;
    height: 8px;
    background: var(--gray-200);
    border-radius: 4px;
    overflow: hidden;
}

.confidence-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--success), var(--primary));
    border-radius: 4px;
}

.confidence-value {
    font-weight: 700;
    color: var(--success);
}

/* Probabilities */
.probabilities-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.prob-item {
    background: var(--gray-50);
    padding: 12px 15px;
    border-radius: 10px;
}

.prob-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 6px;
}

.prob-name {
    font-weight: 500;
    color: var(--gray-600);
}

.prob-value {
    font-weight: 600;
    color: var(--gray-800);
}

.prob-bar {
    height: 8px;
    background: var(--gray-200);
    border-radius: 4px;
    overflow: hidden;
}

.prob-fill {
    height: 100%;
    border-radius: 4px;
    background: var(--primary);
}

/* Lesions */
.lesions-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.lesion-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--gray-50);
}

.lesion-card i {
    font-size: 28px;
}

.lesion-card.positive i { color: var(--danger); }
.lesion-card.negative i { color: var(--success); }

.lesion-info {
    flex: 1;
}

.lesion-info h4 {
    margin: 0 0 3px;
    font-size: 14px;
    color: var(--gray-800);
}

.lesion-info p {
    margin: 0;
    font-size: 12px;
    color: var(--gray-600);
}

.status-badge {
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
}

.lesion-card.positive .status-badge {
    background: rgba(239, 68, 68, 0.2);
    color: var(--danger);
}

.lesion-card.negative .status-badge {
    background: rgba(16, 185, 129, 0.2);
    color: var(--success);
}

/* Recommendations */
.recommendation-box {
    display: flex;
    gap: 15px;
    padding: 20px;
    background: var(--gray-50);
    border-radius: 12px;
}

.recommendation-box i {
    font-size: 24px;
    color: var(--primary);
    opacity: 0.5;
}

.recommendation-box p {
    margin: 0;
    font-size: 16px;
    line-height: 1.5;
    color: var(--gray-800);
}

/* Technical grid */
.technical-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.tech-item {
    background: var(--gray-50);
    padding: 12px;
    border-radius: 8px;
    text-align: center;
}

.tech-item label {
    display: block;
    font-size: 11px;
    color: var(--gray-600);
    text-transform: uppercase;
    margin-bottom: 5px;
}

.tech-item p {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: var(--gray-800);
}

/* Footer */
.report-footer {
    padding: 25px 40px;
    background: var(--gray-50);
    border-top: 1px solid var(--border);
}

.signature-area {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border);
}

.signature-line p {
    margin: 0;
    font-size: 12px;
    color: var(--gray-600);
}

.disclaimer {
    margin-top: 5px;
    font-style: italic;
}

.action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-save, .btn-back, .btn-rapports, .btn-view-rapport {
    padding: 12px 24px;
    border: none;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.btn-save {
    background: var(--success);
    color: white;
}

.btn-save:hover {
    background: #059669;
    transform: translateY(-2px);
}

.btn-back {
    background: var(--primary);
    color: white;
}

.btn-back:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.btn-rapports {
    background: #8b5cf6;
    color: white;
}

.btn-rapports:hover {
    background: #7c3aed;
    transform: translateY(-2px);
}

.btn-view-rapport {
    background: #dbeafe;
    color: var(--primary);
    margin-left: 10px;
}

.btn-view-rapport:hover {
    background: #bfdbfe;
    transform: translateY(-2px);
}

.alert {
    padding: 12px 20px;
    border-radius: 10px;
    background: rgba(16, 185, 129, 0.1);
    color: var(--success);
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.alert i {
    font-size: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .results-page {
        padding: 16px;
    }
    
    .report-section {
        padding: 20px;
    }
    
    .patient-grid,
    .lesions-grid,
    .technical-grid {
        grid-template-columns: 1fr;
    }
    
    .report-header {
        flex-direction: column;
    }
    
    .diagnosis-card {
        flex-direction: column;
        text-align: center;
    }
    
    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn-save, .btn-back, .btn-rapports, .btn-view-rapport {
        justify-content: center;
    }
}

/* Animations */
@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
}

.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 16px 24px;
    border-radius: 12px;
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 12px;
    animation: slideIn 0.3s ease;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    max-width: 400px;
}

.notification-success {
    background: #10b981;
    color: white;
}

.notification-error {
    background: #ef4444;
    color: white;
}

.notification i {
    font-size: 24px;
}

.btn-save.loading {
    opacity: 0.7;
    cursor: not-allowed;
}
</style>

<script>
function saveToRapport() {
    const btn = document.getElementById('saveRapportBtn');
    const originalText = btn.innerHTML;
    
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sauvegarde en cours...';
    btn.disabled = true;
    btn.classList.add('loading');
    
    const analysisId = {{ $analysis->id ?? 0 }};
    const patientId = {{ $analysis->eyeImage->patient_id ?? 0 }};
    const oeil = "{{ $analysis->eyeImage->oeil ?? 'OD' }}";
    
    fetch('/save-rapport', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            analysis_id: analysisId,
            patient_id: patientId,
            oeil: oeil
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check-circle"></i> Sauvegardé !';
            btn.style.background = '#10b981';
            showNotification('Rapport sauvegardé avec succès !', 'success');
            
            // Rediriger vers le rapport après un court délai
            setTimeout(() => {
                window.location.href = data.redirect_url;
            }, 1500);
        } else {
            throw new Error(data.message || 'Erreur lors de la sauvegarde');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        btn.innerHTML = originalText;
        btn.disabled = false;
        btn.classList.remove('loading');
        showNotification('Erreur: ' + error.message, 'error');
    });
}

function showNotification(message, type) {
    // Supprimer les notifications existantes
    document.querySelectorAll('.notification').forEach(el => el.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(notification);
    
    // Auto-supprimer après 5 secondes
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}
</script>
@endsection