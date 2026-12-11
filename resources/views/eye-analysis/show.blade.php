{{-- resources/views/eye-analysis/show.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Résultats de l\'analyse - LumiEyes')

@section('breadcrumb')
    Tableau de bord <i class="fas fa-chevron-right ml-2 mr-2" style="font-size: 0.8rem;"></i> 
    Analyses <i class="fas fa-chevron-right ml-2 mr-2" style="font-size: 0.8rem;"></i> 
    Résultats
@endsection

@section('content')
<div class="results-page">
    <!-- En-tête -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-chart-bar mr-3"></i>
            Résultats de l'analyse
        </h1>
        <p class="page-description">Rapport détaillé de l'analyse du fond d'œil</p>
    </div>

    <!-- Informations patient -->
    <div class="patient-summary">
        <div class="patient-avatar">
            {{ strtoupper(substr($analysis->patient->prenom, 0, 1)) }}{{ strtoupper(substr($analysis->patient->nom, 0, 1)) }}
        </div>
        <div class="patient-details">
            <h2>{{ $analysis->patient->prenom }} {{ $analysis->patient->nom }}</h2>
            <div class="patient-meta">
                <span><i class="fas fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($analysis->patient->date_naissance)->age }} ans</span>
                <span><i class="fas fa-tint"></i> {{ $analysis->patient->type_diabete ?? 'Diabète type 2' }}</span>
                <span><i class="fas fa-chart-line"></i> HbA1c: {{ $analysis->patient->hba1c_dernier ?? 'N/A' }}%</span>
                <span><i class="fas fa-eye"></i> Œil {{ $analysis->oeil }}</span>
            </div>
        </div>
        <div class="analysis-date">
            <i class="fas fa-clock"></i>
            {{ $analysis->created_at->format('d/m/Y H:i') }}
        </div>
    </div>

    <!-- Grille de résultats -->
    <div class="results-grid">
        <!-- Colonne gauche : Image et score -->
        <div class="left-column">
            <!-- Image analysée -->
            <div class="card image-card">
                <div class="card-header">
                    <h3><i class="fas fa-image mr-2"></i> Image analysée</h3>
                </div>
                <div class="card-body">
                    <div class="image-container">
                        <img src="{{ Storage::url($analysis->chemin_fichier) }}" alt="Fond d'œil">
                        <div class="eye-badge">{{ $analysis->oeil }}</div>
                    </div>
                </div>
            </div>

            <!-- Score de confiance -->
            @if($analysis->aiAnalyses->isNotEmpty())
            <div class="card confidence-card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-pie mr-2"></i> Score de confiance</h3>
                </div>
                <div class="card-body">
                    @php $ai = $analysis->aiAnalyses->first(); @endphp
                    <div class="confidence-circle">
                        <svg viewBox="0 0 36 36" class="circular-chart">
                            <path class="circle-bg"
                                d="M18 2.0845
                                a 15.9155 15.9155 0 0 1 0 31.831
                                a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none"
                                stroke="#e2e8f0"
                                stroke-width="3"/>
                            <path class="circle"
                                d="M18 2.0845
                                a 15.9155 15.9155 0 0 1 0 31.831
                                a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none"
                                stroke="#667eea"
                                stroke-width="3"
                                stroke-dasharray="{{ $ai->confiance_prediction * 100 }}, 100"
                                stroke-linecap="round"/>
                            <text x="18" y="20.35" class="percentage">{{ round($ai->confiance_prediction * 100) }}%</text>
                        </svg>
                    </div>
                    <p class="confidence-label">Confiance de l'analyse</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Colonne droite : Résultats détaillés -->
        <div class="right-column">
            <!-- Grade de rétinopathie -->
            <div class="card grade-card">
                <div class="card-header">
                    <h3><i class="fas fa-exclamation-triangle mr-2"></i> Grade de rétinopathie</h3>
                </div>
                <div class="card-body">
                    @if($analysis->aiAnalyses->isNotEmpty())
                        @php
                            $grade = $analysis->aiAnalyses->first()->grade_retinopathie;
                            $gradeNumber = intval(substr($grade, 1));
                            $gradeInfo = [
                                0 => ['label' => 'Normal', 'color' => '#10b981', 'desc' => 'Aucun signe de rétinopathie'],
                                1 => ['label' => 'Léger', 'color' => '#f59e0b', 'desc' => 'Rétinopathie non proliférante légère'],
                                2 => ['label' => 'Modéré', 'color' => '#f97316', 'desc' => 'Rétinopathie non proliférante modérée'],
                                3 => ['label' => 'Sévère', 'color' => '#ef4444', 'desc' => 'Rétinopathie non proliférante sévère'],
                                4 => ['label' => 'Proliférant', 'color' => '#7f1d1d', 'desc' => 'Rétinopathie proliférante']
                            ];
                        @endphp
                        <div class="grade-display" style="background: {{ $gradeInfo[$gradeNumber]['color'] }}20; border-left-color: {{ $gradeInfo[$gradeNumber]['color'] }}">
                            <div class="grade-badge" style="background: {{ $gradeInfo[$gradeNumber]['color'] }}">
                                {{ $grade }}
                            </div>
                            <div class="grade-details">
                                <h4>{{ $gradeInfo[$gradeNumber]['label'] }}</h4>
                                <p>{{ $gradeInfo[$gradeNumber]['desc'] }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Probabilités -->
            @if($analysis->aiAnalyses->isNotEmpty())
            <div class="card probabilities-card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-bar mr-2"></i> Probabilités par grade</h3>
                </div>
                <div class="card-body">
                    @php
                        $probs = [
                            'Normal' => $ai->probabilite_normale,
                            'Léger' => $ai->probabilite_legere,
                            'Modéré' => $ai->probabilite_moderee,
                            'Sévère' => $ai->probabilite_severe,
                            'Proliférant' => $ai->probabilite_proliferante
                        ];
                    @endphp
                    
                    @foreach($probs as $label => $value)
                    @if($value > 0)
                    <div class="probability-item">
                        <div class="probability-label">
                            <span>{{ $label }}</span>
                            <span>{{ round($value * 100) }}%</span>
                        </div>
                        <div class="probability-bar-container">
                            <div class="probability-bar" style="width: {{ $value * 100 }}%"></div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Lésions détectées -->
            <div class="card lesions-card">
                <div class="card-header">
                    <h3><i class="fas fa-biohazard mr-2"></i> Lésions détectées</h3>
                </div>
                <div class="card-body">
                    <div class="lesions-grid">
                        @if($analysis->aiAnalyses->isNotEmpty())
                            @php
                                $lesions = [
                                    ['name' => 'Microanévrismes', 'present' => $ai->presence_microanevrismes, 'icon' => 'fa-circle'],
                                    ['name' => 'Hémorragies', 'present' => $ai->presence_hemorragies, 'icon' => 'fa-tint'],
                                    ['name' => 'Exsudats', 'present' => $ai->presence_exsudats, 'icon' => 'fa-cloud'],
                                    ['name' => 'Néovascularisation', 'present' => $ai->presence_neovascularisation, 'icon' => 'fa-code-branch'],
                                    ['name' => 'Œdème maculaire', 'present' => $ai->presence_macular_edema, 'icon' => 'fa-eye']
                                ];
                            @endphp
                            
                            @foreach($lesions as $lesion)
                            <div class="lesion-item {{ $lesion['present'] ? 'present' : 'absent' }}">
                                <i class="fas {{ $lesion['icon'] }}"></i>
                                <span class="lesion-name">{{ $lesion['name'] }}</span>
                                <span class="lesion-status">
                                    @if($lesion['present'])
                                        <i class="fas fa-check-circle"></i> Détecté
                                    @else
                                        <i class="fas fa-times-circle"></i> Non détecté
                                    @endif
                                </span>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- Recommandations -->
            @if($analysis->aiAnalyses->isNotEmpty() && $ai->recommendations)
            <div class="card recommendations-card">
                <div class="card-header">
                    <h3><i class="fas fa-stethoscope mr-2"></i> Recommandations</h3>
                </div>
                <div class="card-body">
                    <div class="recommendations-content">
                        <i class="fas fa-quote-left"></i>
                        <p>{{ $ai->recommendations }}</p>
                    </div>
                    
                    <div class="action-buttons">
                        <button class="btn btn-secondary" onclick="window.print()">
                            <i class="fas fa-print mr-2"></i> Imprimer
                        </button>
                        <a href="{{ route('patients.nouvelle-analyse', $analysis->patient_id) }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle mr-2"></i> Nouvelle analyse
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Informations techniques -->
            @if($analysis->aiAnalyses->isNotEmpty())
            <div class="card technical-card">
                <div class="card-header">
                    <h3><i class="fas fa-cog mr-2"></i> Informations techniques</h3>
                </div>
                <div class="card-body">
                    <div class="technical-info">
                        <div class="info-row">
                            <span class="info-label">Modèle IA :</span>
                            <span class="info-value">{{ $ai->model_version }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Temps de traitement :</span>
                            <span class="info-value">{{ $ai->temps_traitement_ms }} ms</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Qualité de l'image :</span>
                            <span class="info-value badge {{ $analysis->qualite_image }}">{{ ucfirst($analysis->qualite_image) }}</span>
                        </div>
                        @if($analysis->observations)
                        <div class="info-row">
                            <span class="info-label">Observations :</span>
                            <span class="info-value">{{ $analysis->observations }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
/* ===== STYLES GENERAUX ===== */
.results-page {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    margin-bottom: 30px;
}

.page-title {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 5px 0;
    display: flex;
    align-items: center;
}

.page-description {
    color: #667eea;
    font-size: 16px;
    font-weight: 500;
    margin: 0;
}

/* ===== PATIENT SUMMARY ===== */
.patient-summary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 20px;
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.patient-avatar {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 28px;
    border: 2px solid rgba(255,255,255,0.3);
}

.patient-details {
    flex: 1;
}

.patient-details h2 {
    font-size: 24px;
    font-weight: 600;
    margin: 0 0 10px 0;
}

.patient-meta {
    display: flex;
    gap: 20px;
    font-size: 14px;
    opacity: 0.9;
}

.patient-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.analysis-date {
    text-align: right;
    font-size: 14px;
    opacity: 0.9;
}

.analysis-date i {
    margin-right: 5px;
}

/* ===== GRILLE PRINCIPALE ===== */
.results-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 25px;
}

/* ===== CARDS ===== */
.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    overflow: hidden;
    margin-bottom: 25px;
}

.card-header {
    padding: 20px;
    border-bottom: 1px solid #f1f5f9;
}

.card-header h3 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
    display: flex;
    align-items: center;
}

.card-header h3 i {
    color: #667eea;
}

.card-body {
    padding: 20px;
}

/* ===== IMAGE CARD ===== */
.image-container {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    background: #f8fafc;
}

.image-container img {
    width: 100%;
    height: auto;
    display: block;
}

.eye-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(102, 126, 234, 0.9);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 14px;
}

/* ===== CONFIDENCE CARD ===== */
.confidence-circle {
    width: 150px;
    margin: 0 auto 15px;
}

.circular-chart {
    width: 100%;
    height: auto;
}

.circle-bg {
    stroke: #e2e8f0;
}

.circle {
    stroke: #667eea;
    transition: stroke-dasharray 0.3s ease;
}

.percentage {
    fill: #1e293b;
    font-size: 0.5em;
    text-anchor: middle;
    font-weight: 700;
}

.confidence-label {
    text-align: center;
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

/* ===== GRADE CARD ===== */
.grade-display {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    background: #f8fafc;
    border-radius: 8px;
    border-left: 4px solid;
}

.grade-badge {
    width: 60px;
    height: 60px;
    background: #667eea;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 24px;
    color: white;
}

.grade-details h4 {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 5px 0;
}

.grade-details p {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

/* ===== PROBABILITIES CARD ===== */
.probability-item {
    margin-bottom: 15px;
}

.probability-label {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #1e293b;
    margin-bottom: 5px;
}

.probability-bar-container {
    height: 8px;
    background: #e2e8f0;
    border-radius: 4px;
    overflow: hidden;
}

.probability-bar {
    height: 100%;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    border-radius: 4px;
    transition: width 0.3s ease;
}

/* ===== LESIONS CARD ===== */
.lesions-grid {
    display: grid;
    gap: 12px;
}

.lesion-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #f8fafc;
    border-radius: 8px;
}

.lesion-item i:first-child {
    width: 20px;
    color: #667eea;
}

.lesion-name {
    flex: 1;
    font-weight: 500;
    color: #1e293b;
}

.lesion-status {
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.lesion-item.present .lesion-status {
    color: #10b981;
}

.lesion-item.absent .lesion-status {
    color: #94a3b8;
}

/* ===== RECOMMENDATIONS CARD ===== */
.recommendations-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 8px;
    padding: 25px;
    color: white;
    position: relative;
    margin-bottom: 20px;
}

.recommendations-content i {
    position: absolute;
    top: 15px;
    left: 15px;
    font-size: 24px;
    opacity: 0.2;
    color: white;
}

.recommendations-content p {
    margin: 0;
    line-height: 1.6;
    font-size: 15px;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.2s;
    flex: 1;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-secondary {
    background: white;
    border: 2px solid #667eea;
    color: #667eea;
}

.btn-secondary:hover {
    background: #f0f4ff;
}

/* ===== TECHNICAL CARD ===== */
.technical-info {
    display: grid;
    gap: 12px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

.info-label {
    color: #64748b;
}

.info-value {
    color: #1e293b;
    font-weight: 500;
}

.badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
}

.badge.excellente {
    background: #10b98120;
    color: #10b981;
}
.badge.bonne {
    background: #3b82f620;
    color: #3b82f6;
}
.badge.moyenne {
    background: #f59e0b20;
    color: #f59e0b;
}
.badge.mauvaise {
    background: #ef444420;
    color: #ef4444;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .results-grid {
        grid-template-columns: 1fr;
    }
    
    .patient-summary {
        flex-direction: column;
        text-align: center;
    }
    
    .patient-meta {
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .analysis-date {
        text-align: center;
    }
}

@media (max-width: 768px) {
    .patient-meta {
        flex-direction: column;
        gap: 10px;
    }
    
    .grade-display {
        flex-direction: column;
        text-align: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}

/* ===== UTILS ===== */
.mr-2 { margin-right: 0.5rem; }
.mr-3 { margin-right: 1rem; }
.ml-2 { margin-left: 0.5rem; }
</style>
@endsection