@extends('layouts.dashboard')

@section('title', 'Modifier le Rapport - LumiEyes')

@section('content')
<div class="edit-rapport-page">
    <div class="edit-container">
        <div class="edit-header">
            <h1><i class="fas fa-edit"></i> Modifier le Rapport</h1>
            <a href="{{ route('rapports.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>

        @if(isset($rapport) && $rapport)
        <form action="{{ route('rapports.update', $rapport->id) }}" method="POST" class="edit-form">
            @csrf
            @method('PUT')

            <div class="form-section">
                <h3>Informations du Rapport</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>N° Rapport</label>
                        <input type="text" value="#{{ str_pad($rapport->id, 6, '0', STR_PAD_LEFT) }}" disabled>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="text" value="{{ $rapport->created_at->format('d/m/Y H:i') }}" disabled>
                    </div>
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut" class="form-control">
                            <option value="brouillon" {{ $rapport->statut == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                            <option value="finalise" {{ $rapport->statut == 'finalise' ? 'selected' : '' }}>Finalisé</option>
                            <option value="valide" {{ $rapport->statut == 'valide' ? 'selected' : '' }}>Validé</option>
                            <option value="archive" {{ $rapport->statut == 'archive' ? 'selected' : '' }}>Archivé</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Niveau d'Urgence</label>
                        <select name="niveau_urgence" class="form-control">
                            <option value="routine" {{ $rapport->niveau_urgence == 'routine' ? 'selected' : '' }}>Routine</option>
                            <option value="surveillance" {{ $rapport->niveau_urgence == 'surveillance' ? 'selected' : '' }}>Surveillance</option>
                            <option value="urgent" {{ $rapport->niveau_urgence == 'urgent' ? 'selected' : '' }}>Urgent</option>
                            <option value="tres_urgent" {{ $rapport->niveau_urgence == 'tres_urgent' ? 'selected' : '' }}>Très Urgent</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Patient</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" value="{{ $patient->nom ?? 'N/A' }}" disabled>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" value="{{ $patient->prenom ?? 'N/A' }}" disabled>
                    </div>
                    <div class="form-group">
                        <label>Code Patient</label>
                        <input type="text" value="{{ $patient->code_patient ?? 'N/A' }}" disabled>
                    </div>
                    <div class="form-group">
                        <label>Type de Diabète</label>
                        <input type="text" value="{{ $patient->type_diabete ?? 'N/A' }}" disabled>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Grades et Confiance</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Grade Œil Droit (OD)</label>
                        <select name="grade_od" class="form-control">
                            <option value="R0" {{ $rapport->grade_od == 'R0' ? 'selected' : '' }}>R0 - Normal</option>
                            <option value="R1" {{ $rapport->grade_od == 'R1' ? 'selected' : '' }}>R1 - Léger</option>
                            <option value="R2" {{ $rapport->grade_od == 'R2' ? 'selected' : '' }}>R2 - Modéré</option>
                            <option value="R3" {{ $rapport->grade_od == 'R3' ? 'selected' : '' }}>R3 - Sévère</option>
                            <option value="R4" {{ $rapport->grade_od == 'R4' ? 'selected' : '' }}>R4 - Proliférant</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Confiance OD (%)</label>
                        <input type="number" name="confiance_od" value="{{ round(($rapport->confiance_od ?? 0) * 100) }}" min="0" max="100" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Grade Œil Gauche (OG)</label>
                        <select name="grade_og" class="form-control">
                            <option value="R0" {{ $rapport->grade_og == 'R0' ? 'selected' : '' }}>R0 - Normal</option>
                            <option value="R1" {{ $rapport->grade_og == 'R1' ? 'selected' : '' }}>R1 - Léger</option>
                            <option value="R2" {{ $rapport->grade_og == 'R2' ? 'selected' : '' }}>R2 - Modéré</option>
                            <option value="R3" {{ $rapport->grade_og == 'R3' ? 'selected' : '' }}>R3 - Sévère</option>
                            <option value="R4" {{ $rapport->grade_og == 'R4' ? 'selected' : '' }}>R4 - Proliférant</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Confiance OG (%)</label>
                        <input type="number" name="confiance_og" value="{{ round(($rapport->confiance_og ?? 0) * 100) }}" min="0" max="100" class="form-control">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Lésions - Œil Droit</h3>
                <div class="form-grid">
                    @php
                        $lesionsOD = is_array($rapport->lesions_od) ? $rapport->lesions_od : (json_decode($rapport->lesions_od, true) ?? []);
                    @endphp
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_od[microanevrismes]" value="1" {{ data_get($lesionsOD, 'microanevrismes') ? 'checked' : '' }}>
                        Microanévrismes
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_od[hemorragies]" value="1" {{ data_get($lesionsOD, 'hemorragies') ? 'checked' : '' }}>
                        Hémorragies
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_od[exsudats]" value="1" {{ data_get($lesionsOD, 'exsudats') ? 'checked' : '' }}>
                        Exsudats
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_od[neovascularisation]" value="1" {{ data_get($lesionsOD, 'neovascularisation') ? 'checked' : '' }}>
                        Néovascularisation
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_od[edeme_maculaire]" value="1" {{ data_get($lesionsOD, 'edeme_maculaire') ? 'checked' : '' }}>
                        Œdème maculaire
                    </label>
                </div>
            </div>

            <div class="form-section">
                <h3>Lésions - Œil Gauche</h3>
                <div class="form-grid">
                    @php
                        $lesionsOG = is_array($rapport->lesions_og) ? $rapport->lesions_og : (json_decode($rapport->lesions_og, true) ?? []);
                    @endphp
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_og[microanevrismes]" value="1" {{ data_get($lesionsOG, 'microanevrismes') ? 'checked' : '' }}>
                        Microanévrismes
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_og[hemorragies]" value="1" {{ data_get($lesionsOG, 'hemorragies') ? 'checked' : '' }}>
                        Hémorragies
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_og[exsudats]" value="1" {{ data_get($lesionsOG, 'exsudats') ? 'checked' : '' }}>
                        Exsudats
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_og[neovascularisation]" value="1" {{ data_get($lesionsOG, 'neovascularisation') ? 'checked' : '' }}>
                        Néovascularisation
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="lesions_og[edeme_maculaire]" value="1" {{ data_get($lesionsOG, 'edeme_maculaire') ? 'checked' : '' }}>
                        Œdème maculaire
                    </label>
                </div>
            </div>

            <div class="form-section">
                <h3>Conclusions Cliniques</h3>
                <div class="form-group">
                    <label>Résumé du Diagnostic</label>
                    <textarea name="resume_diagnostic" class="form-control" rows="4">{{ $rapport->resume_diagnostic }}</textarea>
                </div>
                <div class="form-group">
                    <label>Recommandations</label>
                    <textarea name="recommandations" class="form-control" rows="4">{{ $rapport->recommandations }}</textarea>
                </div>
                <div class="form-group">
                    <label>Plan de Traitement</label>
                    <textarea name="plan_traitement" class="form-control" rows="4">{{ $rapport->plan_traitement }}</textarea>
                </div>
            </div>

            <div class="form-section">
                <h3>Suivi</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Prochaine Consultation</label>
                        <input type="date" name="prochaine_consultation_recommandee" value="{{ $rapport->prochaine_consultation_recommandee ? \Carbon\Carbon::parse($rapport->prochaine_consultation_recommandee)->format('Y-m-d') : '' }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Référé à un spécialiste</label>
                        <select name="referé_specialiste" class="form-control">
                            <option value="0" {{ !$rapport->referé_specialiste ? 'selected' : '' }}>Non</option>
                            <option value="1" {{ $rapport->referé_specialiste ? 'selected' : '' }}>Oui</option>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Spécialiste Référent</label>
                        <input type="text" name="specialiste_referent" value="{{ $rapport->specialiste_referent }}" class="form-control" placeholder="Nom du spécialiste">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('rapports.show', $rapport->id) }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Enregistrer les modifications
                </button>
            </div>
        </form>

        @else
        <div class="error-container">
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle fa-3x"></i>
            </div>
            <h2>Aucun rapport trouvé</h2>
            <p>Le rapport que vous cherchez à modifier n'existe pas.</p>
            <a href="{{ route('rapports.index') }}" class="btn-back" style="margin-top: 20px;">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
        @endif

    </div>
</div>

<style>
/* Variables pour le thème */
:root {
    --bg-primary: #f0f2f5;
    --bg-secondary: #ffffff;
    --bg-container: #ffffff;
    --bg-input: #ffffff;
    --bg-checkbox: #f7fafc;
    --bg-error: #f8fafc;
    --text-primary: #1a202c;
    --text-secondary: #475569;
    --text-muted: #718096;
    --text-dark: #1a202c;
    --border-color: #e2e8f0;
    --border-light: #e2e8f0;
    --shadow: rgba(0,0,0,0.08);
    --btn-primary: #8b5cf6;
    --btn-primary-hover: #7c3aed;
    --btn-back: #e2e8f0;
    --btn-back-text: #475569;
    --btn-back-hover: #cbd5e1;
    --btn-cancel: #e2e8f0;
    --btn-cancel-text: #475569;
    --btn-cancel-hover: #cbd5e1;
    --btn-save: #8b5cf6;
    --btn-save-text: white;
    --btn-save-hover: #7c3aed;
    --input-border: #e2e8f0;
    --input-focus: #8b5cf6;
    --input-disabled: #f7fafc;
    --checkbox-border: #e2e8f0;
    --checkbox-hover: #edf2f7;
}

/* Mode sombre */
body.dark-mode {
    --bg-primary: #0f172a;
    --bg-secondary: #1e293b;
    --bg-container: #1e293b;
    --bg-input: #2d3748;
    --bg-checkbox: #2d3748;
    --bg-error: #2d3748;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --text-muted: #94a3b8;
    --text-dark: #f1f5f9;
    --border-color: #334155;
    --border-light: #334155;
    --shadow: rgba(0,0,0,0.3);
    --btn-primary: #8b5cf6;
    --btn-primary-hover: #a78bfa;
    --btn-back: #334155;
    --btn-back-text: #94a3b8;
    --btn-back-hover: #475569;
    --btn-cancel: #334155;
    --btn-cancel-text: #94a3b8;
    --btn-cancel-hover: #475569;
    --btn-save: #8b5cf6;
    --btn-save-text: white;
    --btn-save-hover: #a78bfa;
    --input-border: #334155;
    --input-focus: #8b5cf6;
    --input-disabled: #2d3748;
    --checkbox-border: #334155;
    --checkbox-hover: #2d3748;
}

/* Styles principaux */
.edit-rapport-page {
    padding: 24px;
    background: var(--bg-primary);
    min-height: calc(100vh - 70px);
    transition: background 0.3s ease;
}

.edit-container {
    max-width: 1100px;
    margin: 0 auto;
    background: var(--bg-container);
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 20px var(--shadow);
    transition: all 0.3s ease;
}

.edit-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border-color);
    transition: border-color 0.3s ease;
}

.edit-header h1 {
    font-size: 24px;
    color: var(--text-dark);
    margin: 0;
    transition: color 0.3s ease;
}

.edit-header h1 i {
    color: var(--btn-primary);
    margin-right: 10px;
}

.btn-back {
    padding: 8px 16px;
    background: var(--btn-back);
    color: var(--btn-back-text);
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.btn-back:hover {
    background: var(--btn-back-hover);
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--border-color);
    transition: border-color 0.3s ease;
}

.form-section:last-child {
    border-bottom: none;
}

.form-section h3 {
    color: var(--text-dark);
    font-size: 18px;
    margin-bottom: 20px;
    transition: color 0.3s ease;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    margin-bottom: 5px;
    transition: color 0.3s ease;
}

.form-control {
    padding: 10px 14px;
    border: 1px solid var(--input-border);
    border-radius: 8px;
    font-size: 14px;
    background: var(--bg-input);
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--input-focus);
    outline: none;
    box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
}

.form-control:disabled {
    background: var(--input-disabled);
    color: var(--text-muted);
}

textarea.form-control {
    resize: vertical;
    min-height: 80px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    color: var(--text-primary);
    cursor: pointer;
    padding: 8px 12px;
    background: var(--bg-checkbox);
    border-radius: 8px;
    border: 1px solid var(--checkbox-border);
    transition: all 0.3s ease;
}

.checkbox-label:hover {
    background: var(--checkbox-hover);
}

.checkbox-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--btn-primary);
    cursor: pointer;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid var(--border-color);
    transition: border-color 0.3s ease;
}

.btn-cancel,
.btn-save {
    padding: 10px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-cancel {
    background: var(--btn-cancel);
    color: var(--btn-cancel-text);
}

.btn-cancel:hover {
    background: var(--btn-cancel-hover);
}

.btn-save {
    background: var(--btn-save);
    color: var(--btn-save-text);
}

.btn-save:hover {
    background: var(--btn-save-hover);
    transform: translateY(-2px);
}

.error-container {
    text-align: center;
    padding: 60px 20px;
    background: var(--bg-error);
    border-radius: 12px;
    transition: background 0.3s ease;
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
    transition: color 0.3s ease;
}

@media (max-width: 768px) {
    .edit-container {
        padding: 20px;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .edit-header {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions .btn-cancel,
    .form-actions .btn-save {
        justify-content: center;
    }
}
</style>

<script>
// Appliquer le mode sombre si sauvegardé
document.addEventListener('DOMContentLoaded', function() {
    const darkMode = localStorage.getItem('darkMode') === 'true';
    if (darkMode) {
        document.body.classList.add('dark-mode');
    }
});
</script>
@endsection