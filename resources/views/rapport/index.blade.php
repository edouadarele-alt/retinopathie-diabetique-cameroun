@extends('layouts.dashboard')

@section('title', 'Liste des Rapports - LumiEyes')

@section('content')
<div class="rapport-list-page">
    <div class="page-header">
        <h1><i class="fas fa-file-medical-alt"></i> Rapports d'Analyses</h1>
        <div class="header-actions">
            <input type="text" placeholder="Rechercher un rapport..." class="search-input">
        </div>
    </div>

    <!-- Statistiques -->
    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-number">{{ $stats['total'] ?? 0 }}</span>
            <span class="stat-label">Total rapports</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $stats['this_month'] ?? 0 }}</span>
            <span class="stat-label">Ce mois</span>
        </div>
        <div class="stat-card">
            <span class="stat-number">{{ $stats['urgents'] ?? 0 }}</span>
            <span class="stat-label">Cas urgents</span>
        </div>
    </div>

    <div class="rapport-grid">
        @forelse($rapports as $rapport)
        <div class="rapport-card">
            <div class="card-header">
                <div class="patient-info">
                    <span class="patient-name">{{ $rapport->patient->nom ?? 'N/A' }} {{ $rapport->patient->prenom ?? 'N/A' }}</span>
                    <span class="patient-code">{{ $rapport->patient->code_patient ?? 'N/A' }}</span>
                </div>
                <span class="status-badge {{ $rapport->statut ?? 'brouillon' }}">{{ ucfirst($rapport->statut ?? 'Brouillon') }}</span>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="label">Grade OD</span>
                    <span class="value grade-{{ $rapport->grade_od ?? 'R0' }}">{{ $rapport->grade_od ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Grade OG</span>
                    <span class="value grade-{{ $rapport->grade_og ?? 'R0' }}">{{ $rapport->grade_og ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Confiance OD</span>
                    <span class="value">{{ $rapport->confiance_od ? round($rapport->confiance_od * 100) . '%' : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Confiance OG</span>
                    <span class="value">{{ $rapport->confiance_og ? round($rapport->confiance_og * 100) . '%' : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Urgence</span>
                    <span class="value">{{ $rapport->niveau_urgence ?? 'Routine' }}</span>
                </div>
                <div class="info-row">
                    <span class="label">Date</span>
                    <span class="value">{{ $rapport->created_at ? $rapport->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('rapports.show', $rapport->id) }}" class="btn-view">
                    <i class="fas fa-eye"></i> Voir le rapport
                </a>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-file-medical-alt fa-3x"></i>
            <h3>Aucun rapport</h3>
            <p>Aucun rapport d'analyse n'a été sauvegardé pour le moment.</p>
        </div>
        @endforelse
    </div>

    <div class="pagination-container">
        {{ $rapports->links() }}
    </div>
</div>

<style>
/* Variables pour le thème */
:root {
    --bg-primary: #f0f2f5;
    --bg-secondary: #ffffff;
    --bg-card: #ffffff;
    --bg-card-header: #f7fafc;
    --bg-card-footer: #f7fafc;
    --text-primary: #1a202c;
    --text-secondary: #4a5568;
    --text-muted: #718096;
    --border-color: #e2e8f0;
    --shadow-color: rgba(0,0,0,0.08);
    --shadow-hover: rgba(0,0,0,0.12);
    --input-bg: #ffffff;
    --input-border: #e2e8f0;
    --badge-brouillon: rgba(107, 114, 128, 0.2);
    --badge-brouillon-text: #6b7280;
    --badge-finalise: rgba(59, 130, 246, 0.2);
    --badge-finalise-text: #3b82f6;
    --badge-valide: rgba(16, 185, 129, 0.2);
    --badge-valide-text: #10b981;
    --badge-archive: rgba(107, 114, 128, 0.2);
    --badge-archive-text: #6b7280;
    --btn-primary: #1a56db;
    --btn-primary-hover: #1e40af;
    --empty-icon: #e2e8f0;
}

/* Mode sombre */
body.dark-mode {
    --bg-primary: #0f172a;
    --bg-secondary: #1e293b;
    --bg-card: #1e293b;
    --bg-card-header: #2d3748;
    --bg-card-footer: #2d3748;
    --text-primary: #f1f5f9;
    --text-secondary: #94a3b8;
    --text-muted: #94a3b8;
    --border-color: #334155;
    --shadow-color: rgba(0,0,0,0.3);
    --shadow-hover: rgba(0,0,0,0.4);
    --input-bg: #2d3748;
    --input-border: #334155;
    --badge-brouillon: rgba(148, 163, 184, 0.3);
    --badge-brouillon-text: #94a3b8;
    --badge-finalise: rgba(96, 165, 250, 0.3);
    --badge-finalise-text: #60a5fa;
    --badge-valide: rgba(52, 211, 153, 0.3);
    --badge-valide-text: #34d399;
    --badge-archive: rgba(148, 163, 184, 0.3);
    --badge-archive-text: #94a3b8;
    --btn-primary: #3b82f6;
    --btn-primary-hover: #60a5fa;
    --empty-icon: #334155;
}

/* Styles principaux */
.rapport-list-page {
    padding: 24px;
    background: var(--bg-primary);
    min-height: calc(100vh - 70px);
    transition: background 0.3s ease, color 0.3s ease;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.page-header h1 {
    margin: 0;
    font-size: 24px;
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.page-header h1 i {
    color: var(--btn-primary);
    margin-right: 10px;
}

.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-input {
    padding: 10px 20px;
    border: 1px solid var(--input-border);
    border-radius: 10px;
    font-size: 14px;
    background: var(--input-bg);
    color: var(--text-primary);
    min-width: 250px;
    transition: all 0.3s ease;
}

.search-input::placeholder {
    color: var(--text-muted);
}

.search-input:focus {
    border-color: var(--btn-primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
}

/* Stats */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--bg-secondary);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 2px 8px var(--shadow-color);
    transition: all 0.3s ease;
}

.stat-number {
    display: block;
    font-size: 28px;
    font-weight: 700;
    color: var(--btn-primary);
    transition: color 0.3s ease;
}

.stat-label {
    font-size: 14px;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

/* Grid */
.rapport-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
}

.rapport-card {
    background: var(--bg-secondary);
    border-radius: 12px;
    box-shadow: 0 2px 8px var(--shadow-color);
    overflow: hidden;
    transition: all 0.3s ease;
}

.rapport-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 16px var(--shadow-hover);
}

.card-header {
    padding: 15px 20px;
    background: var(--bg-card-header);
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--border-color);
    transition: all 0.3s ease;
}

.patient-info {
    display: flex;
    flex-direction: column;
}

.patient-name {
    font-weight: 600;
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.patient-code {
    font-size: 12px;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.status-badge.brouillon {
    background: var(--badge-brouillon);
    color: var(--badge-brouillon-text);
}

.status-badge.finalise {
    background: var(--badge-finalise);
    color: var(--badge-finalise-text);
}

.status-badge.valide {
    background: var(--badge-valide);
    color: var(--badge-valide-text);
}

.status-badge.archive {
    background: var(--badge-archive);
    color: var(--badge-archive-text);
}

.card-body {
    padding: 15px 20px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid var(--border-color);
    transition: border-color 0.3s ease;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row .label {
    color: var(--text-muted);
    font-size: 13px;
    transition: color 0.3s ease;
}

.info-row .value {
    font-weight: 500;
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.grade-R0 { color: #10b981; }
.grade-R1 { color: #f59e0b; }
.grade-R2 { color: #f97316; }
.grade-R3 { color: #ef4444; }
.grade-R4 { color: #7f1d1d; }

.card-footer {
    padding: 12px 20px;
    background: var(--bg-card-footer);
    border-top: 1px solid var(--border-color);
    transition: all 0.3s ease;
}

.btn-view {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: var(--btn-primary);
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-view:hover {
    background: var(--btn-primary-hover);
    color: white;
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: var(--bg-secondary);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.empty-state i {
    color: var(--empty-icon);
    margin-bottom: 15px;
    transition: color 0.3s ease;
}

.empty-state h3 {
    margin: 0 0 10px;
    color: var(--text-primary);
    transition: color 0.3s ease;
}

.empty-state p {
    margin: 0;
    color: var(--text-muted);
    transition: color 0.3s ease;
}

.pagination-container {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

.pagination-container .pagination {
    display: flex;
    gap: 5px;
}

.pagination-container .pagination .page-item {
    list-style: none;
}

.pagination-container .pagination .page-link {
    padding: 8px 14px;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    color: var(--text-primary);
    background: var(--bg-secondary);
    text-decoration: none;
    transition: all 0.3s ease;
}

.pagination-container .pagination .page-link:hover {
    background: var(--bg-card-header);
    border-color: var(--btn-primary);
}

.pagination-container .pagination .active .page-link {
    background: var(--btn-primary);
    color: white;
    border-color: var(--btn-primary);
}

.pagination-container .pagination .disabled .page-link {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .rapport-grid {
        grid-template-columns: 1fr;
    }
    
    .page-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-input {
        min-width: auto;
    }
    
    .stats-row {
        grid-template-columns: 1fr;
    }
    
    .header-actions {
        flex-wrap: wrap;
    }
}
</style>
@endsection