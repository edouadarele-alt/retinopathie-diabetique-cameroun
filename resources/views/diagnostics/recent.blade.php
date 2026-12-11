@extends('layouts.dashboard')

@section('title', 'Analyses Récentes - LumiEyes')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Tableau de bord</a> <i class="fas fa-chevron-right ml-2 mr-2" style="font-size: 0.8rem;"></i>
    <span class="active">Analyses récentes</span>
@endsection

@section('content')
<div class="analyses-page">
    <div class="page-header">
        <div class="page-header-left">
            <h1 class="page-title">
                <i class="fas fa-microscope mr-3"></i>Analyses Récentes
            </h1>
            <p class="page-subtitle">Liste et suivi des derniers diagnostics de rétinopathie effectués</p>
        </div>
        <div class="page-header-right">
            <a href="{{ route('new-diagnostic') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nouvelle analyse
            </a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card total-card">
            <div class="stat-icon">
                <i class="fas fa-stethoscope"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $analyses->total() }}</div>
                <div class="stat-label">Total</div>
            </div>
        </div>
        <div class="stat-card validated-card">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $analyses->whereNotNull('valide_par_medecin')->count() }}</div>
                <div class="stat-label">Validées</div>
            </div>
        </div>
        <div class="stat-card pending-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <div class="stat-number">{{ $analyses->whereNull('valide_par_medecin')->count() }}</div>
                <div class="stat-label">En attente</div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Œil</th>
                        <th>Grade</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($analyses as $analysis)
                    <tr>
                        <td>
                            <div class="patient-info">
                                <div class="patient-avatar">
                                    @php
                                        $patient = $analysis->eyeImage->patient ?? null;
                                        if($patient && !empty(trim($patient->nom))) {
                                            $initials = '';
                                            $nameParts = array_filter(explode(' ', trim($patient->nom . ' ' . $patient->prenom)));
                                            $count = 0;
                                            foreach($nameParts as $part) {
                                                if($count < 2) {
                                                    $initials .= strtoupper(substr($part, 0, 1));
                                                    $count++;
                                                }
                                            }
                                            echo $initials ?: 'NN';
                                        } else {
                                            echo 'NN';
                                        }
                                    @endphp
                                </div>
                                <div>
                                    <div class="patient-name">
                                        {{ $patient->nom ?? 'Inconnu' }} {{ $patient->prenom ?? '' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="oeil-badge {{ $analysis->oeil == 'OD' ? 'oeil-droit' : 'oeil-gauche' }}">
                                <i class="fas fa-eye"></i>
                                {{ $analysis->oeil == 'OD' ? 'Droit' : 'Gauche' }}
                            </span>
                        </td>
                        <td>
                            <span class="grade-badge grade-{{ strtolower($analysis->grade_retinopathie ?? 'N/A') }}">
                                {{ $analysis->grade_retinopathie ?? 'N/A' }}
                            </span>
                        </td>
                        <td>
                            <div class="date-info">
                                <div>{{ $analysis->created_at->format('d/m/Y') }}</div>
                                <div class="time">{{ $analysis->created_at->format('H:i') }}</div>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge {{ $analysis->valide_par_medecin ? 'validated' : 'pending' }}">
                                <i class="fas fa-{{ $analysis->valide_par_medecin ? 'check-circle' : 'clock' }}"></i>
                                {{ $analysis->valide_par_medecin ? 'Validé' : 'En attente' }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.analyses.show', $analysis->id) }}" class="btn-action view" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!$analysis->valide_par_medecin)
                                    <button onclick="validateAnalysis({{ $analysis->id }})" class="btn-action validate" title="Valider">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                                <button onclick="deleteAnalysis({{ $analysis->id }}, '{{ addslashes($analysis->eyeImage->patient->nom ?? 'Inconnu') }}')" class="btn-action delete" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                                <h3>Aucune analyse trouvée</h3>
                                <p>Il n'y a actuellement aucun diagnostic enregistré.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="pagination-wrapper">
            <div class="pagination-per-page">
                <label for="perPage">Afficher par page :</label>
                <select id="perPage" onchange="changePerPage(this.value)">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>
            
            @if($analyses->hasPages())
            <div class="pagination-links">
                {{-- onEachSide(1) force Laravel à afficher au maximum 5 pages autour de la page active --}}
                {{ $analyses->onEachSide(1)->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<div id="validateModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-check-circle mr-2 text-success"></i> Valider</h3>
                <button class="modal-close" onclick="closeValidateModal()">&times;</button>
            </div>
            <form id="validateForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Confirmer la validation de cette analyse ?</p>
                    <div class="form-group">
                        <label for="grade_confirme">Grade final</label>
                        <select name="grade_confirme" id="grade_confirme" class="form-control">
                            <option value="">Conserver le grade IA</option>
                            <option value="R0">R0</option>
                            <option value="R1">R1</option>
                            <option value="R2">R2</option>
                            <option value="R3">R3</option>
                            <option value="R4">R4</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="validation_commentaire">Commentaire</label>
                        <textarea name="validation_commentaire" id="validation_commentaire" class="form-control" rows="2" placeholder="Observations..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeValidateModal()">Annuler</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check mr-2"></i> Valider
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="deleteModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-exclamation-triangle mr-2 text-danger"></i> Supprimer</h3>
                <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="warning-icon-wrapper">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <p id="deleteMessage" class="main-warning-text">Supprimer cette analyse ?</p>
                <p class="text-danger-sub"><i class="fas fa-info-circle"></i> Action irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Annuler</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-2"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== VARIABLES ===== */
:root {
    --bg-page: #f5f7fa;
    --bg-card: #ffffff;
    --bg-th: #f8fafc;
    --border: #e2e8f0;
    --border-row: #f1f5f9;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --text-body: #475569;
    --shadow: 0 2px 10px rgba(0,0,0,0.04);
}

body.dark-mode, body.dark, [data-theme="dark"] {
    --bg-page: #0f172a;
    --bg-card: #1e293b;
    --bg-th: #0f172a;
    --border: #334155;
    --border-row: #334155;
    --text-main: #f8fafc;
    --text-muted: #94a3b8;
    --text-body: #cbd5e1;
    --shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.analyses-page {
    color: var(--text-body);
}

/* ===== HEADER ===== */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-main);
    margin: 0;
    display: flex;
    align-items: center;
}

.page-title i {
    color: #667eea;
}

.page-subtitle {
    color: var(--text-muted);
    margin-top: 0.25rem;
    font-size: 0.9rem;
}

/* ===== BUTTONS ===== */
.btn {
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
    font-size: 0.85rem;
    text-decoration: none;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-secondary {
    background: var(--border);
    color: var(--text-body);
}
.btn-secondary:hover {
    background: var(--text-muted);
    color: white;
}

.btn-success {
    background: #10b981;
    color: white;
}
.btn-success:hover {
    background: #059669;
}

.btn-danger {
    background: #ef4444;
    color: white;
}
.btn-danger:hover {
    background: #dc2626;
}

/* ===== STATS ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stat-card {
    background: var(--bg-card);
    border-radius: 10px;
    padding: 1.25rem;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 1rem;
    border-left: 4px solid #667eea;
}

.stat-card.total-card { border-left-color: #667eea; }
.stat-card.validated-card { border-left-color: #10b981; }
.stat-card.pending-card { border-left-color: #f59e0b; }

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.total-card .stat-icon { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.validated-card .stat-icon { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.pending-card .stat-icon { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-main);
    line-height: 1.2;
}

.stat-label {
    color: var(--text-muted);
    font-size: 0.8rem;
}

/* ===== TABLE ===== */
.table-container {
    background: var(--bg-card);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
}

.table-responsive {
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

.table th {
    background: var(--bg-th);
    padding: 0.8rem 1rem;
    text-align: left;
    font-weight: 600;
    color: var(--text-body);
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--border);
}

.table td {
    padding: 0.8rem 1rem;
    border-bottom: 1px solid var(--border-row);
    font-size: 0.85rem;
    color: var(--text-main);
    vertical-align: middle;
}

.table tbody tr:hover {
    background: var(--bg-th);
}

.text-center {
    text-align: center;
}

/* ===== PATIENT ===== */
.patient-info {
    display: flex;
    align-items: center;
    gap: 0.7rem;
}

.patient-avatar {
    width: 34px;
    height: 34px;
    border-radius: 6px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.75rem;
    flex-shrink: 0;
}

.patient-name {
    font-weight: 600;
    color: var(--text-main);
}

/* ===== BADGES ===== */
.oeil-badge {
    padding: 0.25rem 0.6rem;
    border-radius: 16px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}

.oeil-droit { background: #dbeafe; color: #1d4ed8; }
.oeil-gauche { background: #fef3c7; color: #92400e; }

body.dark-mode .oeil-droit { background: #1e3a8a; color: #bfdbfe; }
body.dark-mode .oeil-gauche { background: #78350f; color: #fde68a; }

.grade-badge {
    padding: 0.25rem 0.6rem;
    border-radius: 4px;
    font-size: 0.7rem;
    font-weight: 700;
    display: inline-block;
}

.grade-badge.grade-r0 { background: #d1fae5; color: #065f46; }
.grade-badge.grade-r1 { background: #dbeafe; color: #1e40af; }
.grade-badge.grade-r2 { background: #fef3c7; color: #92400e; }
.grade-badge.grade-r3 { background: #ffedd5; color: #9a3412; }
.grade-badge.grade-r4 { background: #fee2e2; color: #991b1b; }
.grade-badge.grade-n\/a { background: #f1f5f9; color: #475569; }

body.dark-mode .grade-badge.grade-r0 { background: #064e3b; color: #a7f3d0; }
body.dark-mode .grade-badge.grade-r1 { background: #1e3a8a; color: #bfdbfe; }
body.dark-mode .grade-badge.grade-r2 { background: #78350f; color: #fde68a; }
body.dark-mode .grade-badge.grade-r3 { background: #7c2d12; color: #fed7aa; }
body.dark-mode .grade-badge.grade-r4 { background: #7f1d1d; color: #fecaca; }

/* ===== DATE ===== */
.date-info {
    line-height: 1.4;
    font-size: 0.8rem;
}
.date-info .time {
    font-size: 0.7rem;
    color: var(--text-muted);
}

/* ===== STATUS ===== */
.status-badge {
    padding: 0.25rem 0.6rem;
    border-radius: 16px;
    font-size: 0.7rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}

.status-badge.validated { background: #d1fae5; color: #065f46; }
.status-badge.pending { background: #fef3c7; color: #c2410c; }

body.dark-mode .status-badge.validated { background: #064e3b; color: #a7f3d0; }
body.dark-mode .status-badge.pending { background: #7c2d12; color: #ffedd5; }

/* ===== ACTIONS ===== */
.actions {
    display: flex;
    gap: 0.3rem;
    justify-content: center;
}

.btn-action {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
    font-size: 0.8rem;
}

.btn-action.view {
    background: #f1f5f9;
    color: #475569;
}
.btn-action.view:hover {
    background: #e2e8f0;
}

.btn-action.validate {
    background: #e8fbf1;
    color: #10b981;
}
.btn-action.validate:hover {
    background: #d1fae5;
}

.btn-action.delete {
    background: #fff5f5;
    color: #ef4444;
}
.btn-action.delete:hover {
    background: #fee2e2;
}

body.dark-mode .btn-action.view { background: #334155; color: #cbd5e1; }
body.dark-mode .btn-action.validate { background: #064e3b; color: #34d399; }
body.dark-mode .btn-action.delete { background: #451a1a; color: #fca5a5; }

/* ===== EMPTY ===== */
.empty-state {
    padding: 3rem;
    text-align: center;
    color: var(--text-muted);
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: var(--border);
}

.empty-state h3 {
    font-size: 1.1rem;
    color: var(--text-main);
    margin-bottom: 0.3rem;
}

/* =========================================
    PAGINATION NETTOYÉE SUR FENÊTRE DE 5 MAX
   ========================================= */
.pagination-wrapper {
    padding: 0.8rem 1rem;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.8rem;
    background: var(--bg-th);
}

.pagination-per-page {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.8rem;
    color: var(--text-muted);
}

.pagination-per-page select {
    padding: 0.3rem 1.5rem 0.3rem 0.5rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.8rem;
    background: var(--bg-card);
    color: var(--text-main);
    cursor: pointer;
    transition: all 0.2s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.4rem center;
    background-size: 0.9rem;
}

.pagination-per-page select:focus {
    outline: none;
    border-color: #667eea;
}

/* === STYLES PAGINATION LARAVEL === */
.pagination-links nav {
    display: flex;
    align-items: center;
}

.pagination-links .pagination,
.pagination-links ul {
    margin: 0;
    display: flex;
    gap: 0.25rem;
    list-style: none;
    padding: 0;
    align-items: center;
}

.pagination-links li {
    display: inline-block;
}

.pagination-links a,
.pagination-links span,
.pagination-links ul li a,
.pagination-links ul li span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 0.6rem;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    color: var(--text-body);
    text-decoration: none;
    transition: all 0.2s;
    border: 1px solid var(--border);
    background: var(--bg-card);
}

.pagination-links a:hover,
.pagination-links ul li a:hover {
    background: var(--border-row);
    border-color: var(--text-muted);
    color: var(--text-main);
    transform: translateY(-1px);
}

.pagination-links .active span,
.pagination-links ul li.active span {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border-color: #667eea !important;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.pagination-links .disabled span,
.pagination-links ul li.disabled span {
    color: var(--text-muted) !important;
    opacity: 0.5;
    background: var(--bg-th) !important;
    cursor: not-allowed;
    border-color: var(--border) !important;
    transform: none !important;
}

.pagination-links a i,
.pagination-links ul li a i {
    font-size: 0.75rem;
}

/* ===== MODALS ===== */
.modal {
    display: none;
    position: fixed;
    z-index: 2000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(3px);
    align-items: center;
    justify-content: center;
}

.modal.show { display: flex; }

.modal-dialog {
    width: 92%;
    max-width: 450px;
    animation: slideIn 0.2s ease;
}

@keyframes slideIn {
    from { transform: translateY(-15px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.modal-content {
    background: var(--bg-card);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border: 1px solid var(--border);
}

.modal-header {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--bg-th);
}

.modal-header h3 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-main);
}

.text-success { color: #10b981; }
.text-danger { color: #ef4444; }

.modal-close {
    background: none;
    border: none;
    font-size: 1.3rem;
    cursor: pointer;
    color: var(--text-muted);
    padding: 0 0.3rem;
}
.modal-close:hover { color: #ef4444; }

.modal-body {
    padding: 1.25rem;
}
.modal-body p {
    color: var(--text-body);
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.warning-icon-wrapper {
    width: 50px;
    height: 50px;
    background: #fee2e2;
    color: #dc2626;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    margin: 0 auto 1rem;
}
body.dark-mode .warning-icon-wrapper { background: #451a1a; color: #fca5a5; }

.main-warning-text {
    font-weight: 600;
    text-align: center;
    font-size: 1rem;
    color: var(--text-main);
}

.text-danger-sub {
    background: #fff5f5;
    padding: 0.5rem;
    border-radius: 6px;
    font-size: 0.8rem;
    color: #c53030;
    text-align: center;
}
body.dark-mode .text-danger-sub { background: #2a1414; color: #feb2b2; }

.form-group {
    margin-bottom: 0.8rem;
}
.form-group label {
    display: block;
    font-weight: 500;
    color: var(--text-main);
    margin-bottom: 0.3rem;
    font-size: 0.8rem;
}

.form-control {
    width: 100%;
    padding: 0.5rem 0.8rem;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 0.85rem;
    background: var(--bg-card);
    color: var(--text-main);
    transition: all 0.2s;
    box-sizing: border-box;
}
.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
}
textarea.form-control { resize: vertical; min-height: 60px; }

.modal-footer {
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
    background: var(--bg-th);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .stats-grid { grid-template-columns: repeat(3, 1fr); gap: 0.75rem; }
}

@media (max-width: 768px) {
    .stats-grid { grid-template-columns: 1fr; gap: 0.5rem; }
    .page-header { flex-direction: column; align-items: flex-start; }
    .page-header-right { width: 100%; }
    .page-header-right .btn { width: 100%; justify-content: center; }
    .pagination-wrapper { flex-direction: column; align-items: stretch; text-align: center; }
    .pagination-per-page { justify-content: center; }
    .pagination-links { justify-content: center; }
    .pagination-links .pagination { flex-wrap: wrap; justify-content: center; }
    .table th, .table td { padding: 0.5rem 0.7rem; font-size: 0.75rem; }
    .patient-avatar { width: 28px; height: 28px; font-size: 0.65rem; }
    .btn-action { width: 26px; height: 26px; font-size: 0.7rem; }
}
</style>

<script>
// ===== MODALS =====
function validateAnalysis(id) {
    document.getElementById('validateForm').action = `/admin/analyses/${id}/validate`;
    document.getElementById('validateModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeValidateModal() {
    document.getElementById('validateModal').classList.remove('show');
    document.body.style.overflow = '';
}

function deleteAnalysis(id, patientName) {
    document.getElementById('deleteForm').action = `/admin/analyses/${id}`;
    document.getElementById('deleteMessage').innerHTML = `Supprimer l'analyse de <br><strong>${patientName}</strong> ?`;
    document.getElementById('deleteModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
    document.body.style.overflow = '';
}

// ===== FERMER EN CLIQUANT À L'EXTÉRIEUR =====
document.addEventListener('click', function(e) {
    if (e.target === document.getElementById('validateModal')) closeValidateModal();
    if (e.target === document.getElementById('deleteModal')) closeDeleteModal();
});

// ===== FONCTION CHANGER NOMBRE ÉLÉMENTS PAR PAGE =====
function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', 1); // Réinitialise à la première page
    window.location.href = url.toString();
}

// ===== INTERCEPTIONS ET AMÉLIORATIONS DOM =====
document.addEventListener('DOMContentLoaded', function() {
    // Remplacer les symboles de pagination par des icônes
    document.querySelectorAll('.pagination-links a, .pagination-links ul li a').forEach(function(link) {
        const text = link.textContent.trim();
        if (text === '«' || text === '‹' || link.getAttribute('rel') === 'prev') {
            link.innerHTML = '<i class="fas fa-chevron-left"></i>';
        } else if (text === '»' || text === '›' || link.getAttribute('rel') === 'next') {
            link.innerHTML = '<i class="fas fa-chevron-right"></i>';
        }
    });
});

// ===== FERMER AVEC ÉCHAP =====
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeValidateModal();
        closeDeleteModal();
    }
});

// ===== CONFIRMATION SUPPRESSION =====
document.getElementById('deleteForm')?.addEventListener('submit', function(e) {
    if (!confirm('⚠️ Action irréversible. Continuer ?')) {
        e.preventDefault();
    }
});
</script>
@endsection