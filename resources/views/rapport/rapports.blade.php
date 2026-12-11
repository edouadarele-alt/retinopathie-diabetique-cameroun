@extends('layouts.dashboard')

@section('title', 'Rapport d\'Analyse - LumiEyes')

@section('content')
<div class="rapport-page">
    <div class="rapport-container">
        
        @if(isset($rapport) && $rapport)
        <div class="rapport-header">
            <div class="header-left">
                <div class="hospital-info">
                    <h2>Rapport d'Analyse Ophtalmologique</h2>
                    <p>Système de Diagnostic</p>
                </div>
            </div>
            <div class="header-right">
                <div class="rapport-meta">
                    <div class="meta-item">
                        <label>N° Rapport :</label>
                        <span>#{{ str_pad($rapport->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="meta-item">
                        <label>Date :</label>
                        <span>{{ $rapport->created_at ? $rapport->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                    </div>
                    <div class="meta-item">
                        <label>Statut :</label>
                        <span class="status-badge {{ $rapport->statut ?? 'finalise' }}">{{ ucfirst($rapport->statut ?? 'finalisé') }}</span>
                    </div>
                    <div class="meta-item">
                        <label>Urgence :</label>
                        <span class="badge-urgence {{ $rapport->niveau_urgence ?? 'routine' }}">
                            {{ strtoupper(str_replace('_', ' ', $rapport->niveau_urgence ?? 'routine')) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <hr class="separator">

        <div class="rapport-section">
            <h3 class="section-title"><i class="fas fa-user-patient"></i> Informations Générales</h3>
            <div class="patient-grid">
                <div class="info-card">
                    <h4>Patient</h4>
                    <p><strong>Nom complet :</strong> {{ $patient->prenom ?? '' }} {{ $patient->nom ?? 'N/A' }}</p>
                    <p><strong>Date de naissance :</strong> {{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') : 'N/A' }}</p>
                    <p><strong>Type de Diabète :</strong> {{ $patient->type_diabete ?? 'N/A' }}</p>
                    <p><strong>Dernière HbA1c :</strong> {{ $patient->hba1c_dernier ?? 'N/A' }} %</p>
                </div>
                <div class="info-card">
                    <h4>Praticien Référent</h4>
                    <p><strong>Médecin :</strong> {{ $rapport->medecin->name ?? 'Système LumiEyes' }}</p>
                    <p><strong>ID Praticien :</strong> #{{ $rapport->medecin_id ?? 'N/A' }}</p>
                    <p><strong>Type d'analyse :</strong> {{ $rapport->type ?? 'Analyse complète' }}</p>
                </div>
            </div>
        </div>

        <div class="rapport-section">
            <h3 class="section-title"><i class="fas fa-chart-network"></i> Résultats de l'Analyse Automatisée</h3>
            <div class="diagnosis-grid">
                
                <div class="eye-card">
                    <div class="eye-header od">ŒIL DROIT (OD)</div>
                    <div class="eye-body">
                        <div class="grade-box">
                            <span class="grade-label">Grade Rétinopathie</span>
                            <span class="grade-value">{{ $rapport->grade_od ?? 'R0' }}</span>
                        </div>
                        <div class="confidence-bar-container">
                            <label>Indice de confiance : {{ round(($rapport->confiance_od ?? 0) * 100) }}%</label>
                            <div class="confidence-bar">
                                <div class="confidence-fill" style="width: {{ ($rapport->confiance_od ?? 0) * 100 }}%"></div>
                            </div>
                        </div>
                        <h5 class="lesion-title">Lésions détectées :</h5>
                        <ul class="lesion-list">
                            @php
                                $lesionsOD = is_array($rapport->lesions_od) ? $rapport->lesions_od : (json_decode($rapport->lesions_od, true) ?? []);
                            @endphp
                            <li class="{{ data_get($lesionsOD, 'microanevrismes') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOD, 'microanevrismes') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Microanévrismes
                            </li>
                            <li class="{{ data_get($lesionsOD, 'hemorragies') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOD, 'hemorragies') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Hémorragies
                            </li>
                            <li class="{{ data_get($lesionsOD, 'exsudats') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOD, 'exsudats') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Exsudats durs / mous
                            </li>
                            <li class="{{ data_get($lesionsOD, 'neovascularisation') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOD, 'neovascularisation') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Néovascularisation
                            </li>
                            <li class="{{ data_get($lesionsOD, 'edeme_maculaire') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOD, 'edeme_maculaire') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Œdème maculaire
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="eye-card">
                    <div class="eye-header og">ŒIL GAUCHE (OG)</div>
                    <div class="eye-body">
                        <div class="grade-box">
                            <span class="grade-label">Grade Rétinopathie</span>
                            <span class="grade-value">{{ $rapport->grade_og ?? 'R0' }}</span>
                        </div>
                        <div class="confidence-bar-container">
                            <label>Indice de confiance : {{ round(($rapport->confiance_og ?? 0) * 100) }}%</label>
                            <div class="confidence-bar">
                                <div class="confidence-fill" style="width: {{ ($rapport->confiance_og ?? 0) * 100 }}%"></div>
                            </div>
                        </div>
                        <h5 class="lesion-title">Lésions détectées :</h5>
                        <ul class="lesion-list">
                            @php
                                $lesionsOG = is_array($rapport->lesions_og) ? $rapport->lesions_og : (json_decode($rapport->lesions_og, true) ?? []);
                            @endphp
                            <li class="{{ data_get($lesionsOG, 'microanevrismes') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOG, 'microanevrismes') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Microanévrismes
                            </li>
                            <li class="{{ data_get($lesionsOG, 'hemorragies') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOG, 'hemorragies') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Hémorragies
                            </li>
                            <li class="{{ data_get($lesionsOG, 'exsudats') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOG, 'exsudats') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Exsudats durs / mous
                            </li>
                            <li class="{{ data_get($lesionsOG, 'neovascularisation') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOG, 'neovascularisation') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Néovascularisation
                            </li>
                            <li class="{{ data_get($lesionsOG, 'edeme_maculaire') ? 'present' : 'absent' }}">
                                <i class="fas {{ data_get($lesionsOG, 'edeme_maculaire') ? 'fa-check-circle' : 'fa-times-circle' }}"></i> Œdème maculaire
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        <div class="rapport-section">
            <h3 class="section-title"><i class="fas fa-file-medical-alt"></i> Conclusions Cliniques</h3>
            <div class="text-block">
                <h4>Résumé du Diagnostic</h4>
                <p class="pre-wrapped">{{ $rapport->resume_diagnostic ?? 'Aucun résumé généré.' }}</p>
            </div>
            
            <div class="text-block" style="margin-top: 20px;">
                <h4>Recommandations & Suivi</h4>
                <p class="pre-wrapped">{{ $rapport->recommandations ?? 'Aucune recommandation disponible.' }}</p>
            </div>

            <div class="text-block" style="margin-top: 20px;">
                <h4>Plan de Traitement Proposé</h4>
                <p class="pre-wrapped">{{ $rapport->plan_traitement ?? 'Pas de plan de traitement spécifié.' }}</p>
            </div>
        </div>

        <div class="rapport-section">
            <h3 class="section-title"><i class="fas fa-calendar-check"></i> Planification du Suivi</h3>
            <div class="followup-grid">
                <div class="followup-item">
                    <label>Prochaine Consultation Recommandée :</label>
                    <span>
                        {{ $rapport->prochaine_consultation_recommandee ? \Carbon\Carbon::parse($rapport->prochaine_consultation_recommandee)->format('d/m/Y') : 'À déterminer' }}
                    </span>
                </div>
                <div class="followup-item">
                    <label>Référé à un spécialiste :</label>
                    <span class="badge-specialiste {{ $rapport->referé_specialiste ? 'oui' : 'non' }}">
                        {{ $rapport->referé_specialiste ? 'OUI - Ophtalmologue / Rétinologue' : 'NON - Suivi standard' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Actions du rapport -->
        <div class="rapport-actions">
            <a href="{{ route('rapports.index') }}" class="btn-rapports secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
            <a href="{{ route('rapports.edit', $rapport->id) }}" class="btn-rapports primary">
                <i class="fas fa-edit"></i> Modifier le rapport
            </a>
            <a href="{{ route('rapports.print', $rapport->id) }}" target="_blank" class="btn-rapports success">
                <i class="fas fa-print"></i> Imprimer
            </a>
        </div>

        @else
        <!-- Message d'erreur -->
        <div class="error-container">
            <div class="error-icon">
                <i class="fas fa-file-medical-alt fa-4x"></i>
            </div>
            <h2>Aucun rapport trouvé</h2>
            <p>Le rapport demandé n'existe pas ou n'a pas pu être chargé correctement.</p>
            <a href="{{ route('rapports.index') }}" class="btn-rapports secondary" style="padding: 12px 30px; font-size: 16px;">
                <i class="fas fa-arrow-left"></i> Retour à la liste des rapports
            </a>
        </div>
        @endif

    </div>
</div>

<style>
/* Variables pour le thème */
:root {
    --bg-primary: #f8fafc;
    --bg-secondary: #ffffff;
    --bg-card: #ffffff;
    --bg-meta: #f1f5f9;
    --bg-info-card: #f8fafc;
    --bg-text-block: #f8fafc;
    --bg-followup: #f8fafc;
    --bg-error: #f8fafc;
    --text-primary: #1e293b;
    --text-secondary: #64748b;
    --text-muted: #94a3b8;
    --text-dark: #0f172a;
    --border-color: #e2e8f0;
    --border-light: #cbd5e1;
    --shadow: rgba(0,0,0,0.05);
    --badge-routine: #e0f2fe;
    --badge-routine-text: #0369a1;
    --badge-surveillance: #fef3c7;
    --badge-surveillance-text: #b45309;
    --badge-urgent: #fee2e2;
    --badge-urgent-text: #b91c1c;
    --badge-finalise-bg: #dcfce7;
    --badge-finalise-text: #15803d;
    --btn-primary: #8b5cf6;
    --btn-primary-hover: #7c3aed;
    --btn-secondary: #e2e8f0;
    --btn-secondary-text: #475569;
    --btn-secondary-hover: #cbd5e1;
    --btn-success: #10b981;
    --btn-success-hover: #059669;
    --eye-od: #2563eb;
    --eye-og: #0d9488;
    --confidence-fill: #10b981;
    --lesion-present: #b91c1c;
    --lesion-absent: #64748b;
    --badge-specialiste-oui: #fee2e2;
    --badge-specialiste-oui-text: #991b1b;
    --badge-specialiste-non: #dcfce7;
    --badge-specialiste-non-text: #166534;
}

/* Mode sombre */
body.dark-mode {
    --bg-primary: #0f172a;
    --bg-secondary: #1e293b;
    --bg-card: #1e293b;
    --bg-meta: #2d3748;
    --bg-info-card: #2d3748;
    --bg-text-block: #2d3748;
    --bg-followup: #2d3748;
    --bg-error: #2d3748;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --text-muted: #94a3b8;
    --text-dark: #f1f5f9;
    --border-color: #334155;
    --border-light: #475569;
    --shadow: rgba(0,0,0,0.3);
    --badge-routine: #0c4a6e;
    --badge-routine-text: #7dd3fc;
    --badge-surveillance: #78350f;
    --badge-surveillance-text: #fcd34d;
    --badge-urgent: #7f1d1d;
    --badge-urgent-text: #fca5a5;
    --badge-finalise-bg: #065f46;
    --badge-finalise-text: #6ee7b7;
    --btn-primary: #8b5cf6;
    --btn-primary-hover: #a78bfa;
    --btn-secondary: #334155;
    --btn-secondary-text: #94a3b8;
    --btn-secondary-hover: #475569;
    --btn-success: #059669;
    --btn-success-hover: #34d399;
    --eye-od: #3b82f6;
    --eye-og: #2dd4bf;
    --confidence-fill: #34d399;
    --lesion-present: #f87171;
    --lesion-absent: #94a3b8;
    --badge-specialiste-oui: #7f1d1d;
    --badge-specialiste-oui-text: #fca5a5;
    --badge-specialiste-non: #065f46;
    --badge-specialiste-non-text: #6ee7b7;
}

/* Styles principaux */
.rapport-page {
    padding: 30px;
    background: var(--bg-primary);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.rapport-container {
    max-width: 1100px;
    margin: 0 auto;
    background: var(--bg-secondary);
    border-radius: 12px;
    box-shadow: 0 4px 20px var(--shadow);
    padding: 30px;
    transition: all 0.3s ease;
}

.rapport-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}

.hospital-info h2 {
    font-size: 24px;
    color: var(--text-dark);
    margin: 5px 0;
    transition: color 0.3s ease;
}

.hospital-info p {
    color: var(--text-secondary);
    margin: 0;
    transition: color 0.3s ease;
}

.rapport-meta {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    background: var(--bg-meta);
    padding: 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.meta-item label {
    font-weight: 600;
    font-size: 13px;
    color: var(--text-secondary);
    transition: color 0.3s ease;
}

.meta-item span {
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.status-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
}

.status-badge.finalise {
    background: var(--badge-finalise-bg);
    color: var(--badge-finalise-text);
}

.badge-urgence {
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
}

.badge-urgence.routine {
    background: var(--badge-routine);
    color: var(--badge-routine-text);
}

.badge-urgence.surveillance {
    background: var(--badge-surveillance);
    color: var(--badge-surveillance-text);
}

.badge-urgence.urgent,
.badge-urgence.tres_urgent {
    background: var(--badge-urgent);
    color: var(--badge-urgent-text);
}

.separator {
    border: 0;
    height: 1px;
    background: var(--border-color);
    margin: 30px 0;
    transition: background 0.3s ease;
}

.rapport-section {
    margin-bottom: 35px;
}

.section-title {
    font-size: 18px;
    color: var(--text-dark);
    border-left: 4px solid var(--btn-primary);
    padding-left: 10px;
    margin-bottom: 20px;
    transition: color 0.3s ease;
}

.patient-grid,
.diagnosis-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.info-card {
    background: var(--bg-info-card);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 20px;
    transition: all 0.3s ease;
}

.info-card h4 {
    margin-top: 0;
    color: var(--text-secondary);
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 10px;
    transition: all 0.3s ease;
}

.info-card p {
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.info-card p strong {
    color: var(--text-dark);
    transition: color 0.3s ease;
}

.eye-card {
    border: 1px solid var(--border-color);
    border-radius: 8px;
    overflow: hidden;
    transition: border-color 0.3s ease;
}

.eye-header {
    padding: 12px;
    font-weight: bold;
    text-align: center;
    color: white;
}

.eye-header.od {
    background: var(--eye-od);
}

.eye-header.og {
    background: var(--eye-og);
}

.eye-body {
    padding: 20px;
    background: var(--bg-card);
    transition: background 0.3s ease;
}

.grade-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--bg-meta);
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
    transition: background 0.3s ease;
}

.grade-label {
    color: var(--text-secondary);
    transition: color 0.3s ease;
}

.grade-value {
    font-size: 22px;
    font-weight: 800;
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.confidence-bar-container label {
    color: var(--text-secondary);
    transition: color 0.3s ease;
}

.confidence-bar {
    height: 8px;
    background: var(--border-color);
    border-radius: 4px;
    overflow: hidden;
    margin-top: 5px;
    margin-bottom: 15px;
    transition: background 0.3s ease;
}

.confidence-fill {
    height: 100%;
    background: var(--confidence-fill);
    transition: background 0.3s ease;
}

.lesion-title {
    color: var(--text-secondary);
    margin: 10px 0 5px;
    transition: color 0.3s ease;
}

.lesion-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.lesion-list li {
    padding: 6px 0;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    transition: color 0.3s ease;
}

.lesion-list li.present {
    color: var(--lesion-present);
    font-weight: 500;
}

.lesion-list li.absent {
    color: var(--lesion-absent);
}

.text-block {
    background: var(--bg-text-block);
    padding: 20px;
    border-radius: 8px;
    border-left: 3px solid var(--border-light);
    transition: all 0.3s ease;
}

.text-block h4 {
    margin-top: 0;
    color: var(--text-dark);
    transition: color 0.3s ease;
}

.pre-wrapped {
    white-space: pre-wrap;
    color: var(--text-primary);
    line-height: 1.6;
    transition: color 0.3s ease;
}

.followup-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    background: var(--bg-followup);
    padding: 20px;
    border-radius: 8px;
    transition: background 0.3s ease;
}

.followup-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.followup-item label {
    color: var(--text-secondary);
    font-weight: 500;
    transition: color 0.3s ease;
}

.followup-item span {
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.badge-specialiste {
    font-weight: bold;
    padding: 4px 10px;
    border-radius: 4px;
    display: inline-block;
    width: max-content;
}

.badge-specialiste.oui {
    background: var(--badge-specialiste-oui);
    color: var(--badge-specialiste-oui-text);
}

.badge-specialiste.non {
    background: var(--badge-specialiste-non);
    color: var(--badge-specialiste-non-text);
}

/* Actions */
.rapport-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid var(--border-color);
    transition: border-color 0.3s ease;
}

.btn-rapports {
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-rapports.primary {
    background: var(--btn-primary);
    color: white;
}

.btn-rapports.primary:hover {
    background: var(--btn-primary-hover);
}

.btn-rapports.secondary {
    background: var(--btn-secondary);
    color: var(--btn-secondary-text);
}

.btn-rapports.secondary:hover {
    background: var(--btn-secondary-hover);
}

.btn-rapports.success {
    background: var(--btn-success);
    color: white;
}

.btn-rapports.success:hover {
    background: var(--btn-success-hover);
}

/* Error */
.error-container {
    text-align: center;
    padding: 60px 20px;
}

.error-icon {
    margin-bottom: 20px;
}

.error-icon i {
    color: var(--border-color);
    transition: color 0.3s ease;
}

.error-container h2 {
    color: var(--text-dark);
    margin: 20px 0 10px;
    transition: color 0.3s ease;
}

.error-container p {
    color: var(--text-secondary);
    margin-bottom: 30px;
    transition: color 0.3s ease;
}

@media (max-width: 768px) {
    .rapport-header,
    .patient-grid,
    .diagnosis-grid,
    .followup-grid {
        grid-template-columns: 1fr;
        flex-direction: column;
    }
    
    .rapport-actions {
        flex-direction: column;
    }
    
    .rapport-actions .btn-rapports {
        justify-content: center;
    }
    
    .rapport-meta {
        grid-template-columns: 1fr 1fr;
    }
}
</style>
@endsection