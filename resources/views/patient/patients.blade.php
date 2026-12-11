@extends('layouts.dashboard')

@section('title', 'Gestion des Patients - LumiEyes')

@section('breadcrumb')
    Tableau de bord <i class="fas fa-chevron-right ml-2 mr-2" style="font-size: 0.8rem;"></i> Patients
@endsection

@section('content')
<div class="patients-page">
    <!-- Notification de succès -->
    @if(session('success'))
    <div class="alert alert-success">
        <div class="alert-content">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button class="alert-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        <div class="alert-content">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
        <button class="alert-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    <!-- En-tête -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-users-medical mr-3"></i>
                Gestion des Patients
            </h1>
            <p class="page-description">Consultez et gérez l'ensemble des patients diabétiques</p>
            
            <div class="header-stats">
                <div class="stat-badge">
                    <span class="stat-number">{{ $totalPatients ?? 0 }}</span>
                    <span class="stat-label">Patients</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-badge">
                    <span class="stat-number">{{ $activePatients ?? 0 }}</span>
                    <span class="stat-label">Actifs</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-badge">
                    <span class="stat-number">{{ $patients->where('sexe', 'F')->count() }}</span>
                    <span class="stat-label">Femmes</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-badge">
                    <span class="stat-number">{{ $patients->where('sexe', 'M')->count() }}</span>
                    <span class="stat-label">Hommes</span>
                </div>
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('patients.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle mr-2"></i>
                Nouveau Patient
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-injured"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-title">Patients Diabétiques</h3>
                <div class="stat-value">{{ $totalPatients ?? 0 }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-title">Moyenne HbA1c</h3>
                <div class="stat-value">
                    @php
                        $hba1cAvg = $patients->where('hba1c_dernier', '>', 0)->avg('hba1c_dernier');
                    @endphp
                    {{ $hba1cAvg ? number_format($hba1cAvg, 1) : '0.0' }}%
                </div>
                <div class="stat-detail">
                    <span class="detail-label">Cible: < 7%</span>
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-title">Analyses Récentes</h3>
                <div class="stat-value">{{ $analysesCount ?? 0 }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-title">Suivi Actif</h3>
                <div class="stat-value">{{ $consultationsCount ?? 0 }}</div>
                <div class="stat-detail">
                    <span class="detail-label">Consultations</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau des Patients -->
    <div class="patients-table-container">
        <div class="table-controls">
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" id="patientSearch" placeholder="Rechercher un patient...">
            </div>
            <div class="table-filters">
                <select class="filter-select" onchange="filterByType(this.value)">
                    <option value="all">Tous Types</option>
                    <option value="Type 1">Type 1</option>
                    <option value="Type 2">Type 2</option>
                    <option value="Gestationnel">Gestationnel</option>
                    <option value="Autre">Autre</option>
                </select>
                
                <select class="filter-select" onchange="filterByStatus(this.value)">
                    <option value="all">Tous Statuts</option>
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                    <option value="suivi">En suivi</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="patients-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Code</th>
                        <th>Âge</th>
                        <th>Téléphone</th>
                        <th>Type Diabète</th>
                        <th>HbA1c</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($patients as $patient)
                    @php
                        $age = $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->diffInYears(now()) : null;
                        $lastHba1c = $patient->hba1c_dernier ?? null;
                        $isHighRisk = $lastHba1c > 8.5 || $patient->hypertension || $patient->tabagisme;
                        $consultationCount = $patient->consultations_count ?? 0;
                        $analysisCount = $patient->eye_images_count ?? 0;
                        $rapportsCount = $patient->rapports_count ?? 0;
                        $status = $patient->status ?? 'actif';
                    @endphp
                    
                    <tr class="patient-row" 
                        data-id="{{ $patient->id }}" 
                        data-type="{{ $patient->type_diabete }}" 
                        data-status="{{ $status }}"
                        data-risk="{{ $isHighRisk ? 'high' : 'normal' }}">
                        
                        <td>
                            <div class="patient-info">
                                <div class="patient-avatar">
                                    {{ strtoupper(substr($patient->prenom, 0, 1)) }}{{ strtoupper(substr($patient->nom, 0, 1)) }}
                                    @if($isHighRisk)
                                    <span class="risk-indicator"></span>
                                    @endif
                                </div>
                                <div class="patient-details">
                                    <strong>{{ $patient->prenom }} {{ $patient->nom }}</strong>
                                    <small>{{ $patient->email ? substr($patient->email, 0, 25) . (strlen($patient->email) > 25 ? '...' : '') : 'Pas d\'email' }}</small>
                                </div>
                            </div>
                        </td>
                        
                        <td>
                            <span class="patient-code">{{ $patient->code_patient ?? 'PAT' . str_pad($patient->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        
                        <td>{{ $age ?? '-' }} ans</td>
                        
                        <td>{{ $patient->telephone ?? '-' }}</td>
                        
                        <td>
                            <span class="diabete-badge type-{{ strtolower(str_replace(' ', '-', $patient->type_diabete ?? 'other')) }}">
                                {{ $patient->type_diabete ?? 'Non spécifié' }}
                            </span>
                        </td>
                        
                        <td>
                            @if($lastHba1c)
                            <div class="hba1c-value {{ $lastHba1c > 7 ? ($lastHba1c > 8.5 ? 'critical' : 'high') : 'normal' }}">
                                {{ $lastHba1c }}%
                                @if($patient->date_hba1c)
                                <small>{{ \Carbon\Carbon::parse($patient->date_hba1c)->format('d/m/Y') }}</small>
                                @endif
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        
                        <td>
                            <span class="status-badge status-{{ $status }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('patients.show', $patient->id) }}" class="btn-action" title="Dossier">
                                    <i class="fas fa-folder-open"></i>
                                </a>
                                <a href="{{ route('patients.edit', $patient->id) }}" class="btn-action" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('patients.nouvelle-analyse', $patient->id) }}" class="btn-action" title="Analyser">
                                    <i class="fas fa-camera"></i>
                                </a>
                                <button class="btn-action btn-delete" 
                                        title="Supprimer"
                                        onclick="confirmDeletePatient({{ $patient->id }}, '{{ $patient->prenom }} {{ $patient->nom }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    
                    @if(count($patients) === 0)
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-user-injured"></i>
                                </div>
                                <h3>Aucun patient trouvé</h3>
                                <p>Commencez par ajouter votre premier patient diabétique</p>
                                <a href="{{ route('patients.create') }}" class="btn btn-primary">
                                    <i class="fas fa-user-plus mr-2"></i>
                                    Ajouter un Patient
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($patients->hasPages())
        <div class="pagination-container">
            <div class="pagination-info">
                <span class="showing-info">
                    Affichage <strong>{{ $patients->firstItem() ?? 0 }}-{{ $patients->lastItem() ?? 0 }}</strong> sur {{ $patients->total() }} patients
                </span>
            </div>
            <div class="pagination-controls">
                @if($patients->onFirstPage())
                <button class="pagination-btn disabled">
                    <i class="fas fa-chevron-left"></i>
                </button>
                @else
                <a href="{{ $patients->previousPageUrl() }}" class="pagination-btn">
                    <i class="fas fa-chevron-left"></i>
                </a>
                @endif
                
                <div class="page-numbers">
                    @php
                        $current = $patients->currentPage();
                        $last = $patients->lastPage();
                        $start = max(1, $current - 2);
                        $end = min($last, $current + 2);
                    @endphp
                    
                    @if($start > 1)
                    <a href="{{ $patients->url(1) }}" class="page-number">1</a>
                    @if($start > 2)<span class="page-dots">...</span>@endif
                    @endif
                    
                    @for($i = $start; $i <= $end; $i++)
                    <a href="{{ $patients->url($i) }}" class="page-number {{ $i == $current ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                    @endfor
                    
                    @if($end < $last)
                    @if($end < $last - 1)<span class="page-dots">...</span>@endif
                    <a href="{{ $patients->url($last) }}" class="page-number">{{ $last }}</a>
                    @endif
                </div>
                
                @if($patients->hasMorePages())
                <a href="{{ $patients->nextPageUrl() }}" class="pagination-btn">
                    <i class="fas fa-chevron-right"></i>
                </a>
                @else
                <button class="pagination-btn disabled">
                    <i class="fas fa-chevron-right"></i>
                </button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal de suppression -->
<div id="deleteModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3><i class="fas fa-trash mr-2"></i> Confirmer la suppression</h3>
            <button class="modal-close" onclick="closeDeleteModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="warning-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h4 id="deletePatientName"></h4>
            <p>Êtes-vous sûr de vouloir supprimer ce patient ? Cette action est irréversible.</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeDeleteModal()">
                Annuler
            </button>
            <button class="btn btn-danger" id="confirmDeleteBtn">
                <i class="fas fa-trash mr-2"></i>
                Supprimer définitivement
            </button>
        </div>
    </div>
</div>

<style>
/* ===== STYLES GENERAUX ===== */
.patients-page {
    padding: 20px;
    background: #f5f7fa;
    min-height: calc(100vh - 70px);
}

/* Alertes */
.alert {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 15px;
    z-index: 9999;
    animation: slideInRight 0.3s ease-out;
    max-width: 400px;
    border-left: 4px solid;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border-left-color: #10b981;
}

.alert-error {
    background: #fee2e2;
    color: #dc2626;
    border-left-color: #ef4444;
}

.alert-content {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
}

.alert-close {
    background: rgba(0,0,0,0.1);
    border: none;
    width: 28px;
    height: 28px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}

.alert-close:hover {
    background: rgba(0,0,0,0.2);
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* En-tête de page */
.page-header {
    background: white;
    padding: 25px 30px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 20px;
}

.header-content {
    flex: 1;
}

.page-title {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 10px 0;
    display: flex;
    align-items: center;
}

.page-description {
    color: #64748b;
    margin: 0 0 20px 0;
    font-size: 16px;
}

.header-stats {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.stat-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 80px;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #334155;
}

.stat-label {
    font-size: 14px;
    color: #64748b;
    margin-top: 5px;
}

.stat-divider {
    width: 1px;
    height: 40px;
    background: #e2e8f0;
}

.header-actions {
    display: flex;
    gap: 15px;
    align-items: center;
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

.btn-primary:hover {
    background: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* Cartes de statistiques */
.stats-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: transform 0.2s;
    border-top: 4px solid #3b82f6;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    margin-bottom: 20px;
}

.stat-title {
    font-size: 14px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin: 0 0 10px 0;
}

.stat-value {
    font-size: 32px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 10px 0;
    line-height: 1;
}

.stat-detail {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #64748b;
}

/* Conteneur du tableau */
.patients-table-container {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.table-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 20px;
}

.search-container {
    position: relative;
    flex: 1;
    min-width: 300px;
}

.search-container i.fa-search {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    z-index: 1;
}

.search-container input {
    width: 100%;
    padding: 12px 20px 12px 45px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: #f8fafc;
    transition: all 0.2s;
}

.search-container input:focus {
    outline: none;
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.table-filters {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.filter-select {
    padding: 10px 15px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    color: #475569;
    font-size: 14px;
    min-width: 150px;
    cursor: pointer;
}

.filter-select:focus {
    outline: none;
    border-color: #3b82f6;
}

/* Tableau */
.table-responsive {
    overflow-x: auto;
}

.patients-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

.patients-table thead {
    background: #f8fafc;
    border-bottom: 2px solid #e2e8f0;
}

.patients-table th {
    padding: 15px 20px;
    text-align: left;
    font-weight: 600;
    color: #475569;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.patients-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.2s;
}

.patients-table tbody tr:hover {
    background: #f8fafc;
}

.patients-table td {
    padding: 20px;
    vertical-align: middle;
}

/* Informations patient */
.patient-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.patient-avatar {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    position: relative;
    flex-shrink: 0;
}

.risk-indicator {
    position: absolute;
    top: -5px;
    right: -5px;
    width: 12px;
    height: 12px;
    background: #ef4444;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 2px 4px rgba(239, 68, 68, 0.4);
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}

.patient-details strong {
    display: block;
    color: #1e293b;
    font-size: 16px;
    margin-bottom: 5px;
}

.patient-details small {
    color: #64748b;
    font-size: 13px;
}

.patient-code {
    font-family: 'Courier New', monospace;
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 13px;
    color: #475569;
}

/* Badges */
.diabete-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: inline-block;
}

.type-type-1 {
    background: #dbeafe;
    color: #1e40af;
}

.type-type-2 {
    background: #f3e8ff;
    color: #7c3aed;
}

.type-gestationnel {
    background: #fce7f3;
    color: #be185d;
}

.type-other {
    background: #f3f4f6;
    color: #4b5563;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    display: inline-block;
}

.status-actif {
    background: #d1fae5;
    color: #065f46;
}

.status-inactif {
    background: #f3f4f6;
    color: #4b5563;
}

.status-suivi {
    background: #dbeafe;
    color: #1e40af;
}

.status-urgent {
    background: #fee2e2;
    color: #dc2626;
}

/* Valeur HbA1c */
.hba1c-value {
    font-weight: 700;
    font-size: 14px;
}

.hba1c-value.normal {
    color: #10b981;
}

.hba1c-value.high {
    color: #f59e0b;
}

.hba1c-value.critical {
    color: #ef4444;
    font-weight: 800;
}

.hba1c-value small {
    display: block;
    color: #94a3b8;
    font-size: 12px;
    margin-top: 2px;
}

/* Boutons d'action */
.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-action {
    width: 36px;
    height: 36px;
    border: 1px solid #e2e8f0;
    background: white;
    border-radius: 6px;
    color: #64748b;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}

.btn-action:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #475569;
    transform: translateY(-2px);
}

.btn-delete:hover {
    background: #fee2e2;
    border-color: #fecaca;
    color: #dc2626;
}

/* État vide */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: #f8fafc;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: #94a3b8;
    font-size: 32px;
}

.empty-state h3 {
    font-size: 20px;
    color: #1e293b;
    margin-bottom: 10px;
}

.empty-state p {
    color: #64748b;
    margin-bottom: 25px;
    font-size: 16px;
}

/* Pagination */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
    flex-wrap: wrap;
    gap: 15px;
}

.pagination-info {
    font-size: 14px;
    color: #64748b;
}

.pagination-info strong {
    color: #1e293b;
}

.pagination-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.pagination-btn {
    width: 40px;
    height: 40px;
    border: 2px solid #e2e8f0;
    background: white;
    border-radius: 6px;
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}

.pagination-btn:hover:not(.disabled) {
    border-color: #3b82f6;
    color: #3b82f6;
}

.pagination-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.page-numbers {
    display: flex;
    gap: 5px;
}

.page-number {
    min-width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid transparent;
    background: white;
    border-radius: 6px;
    color: #475569;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
}

.page-number:hover {
    background: #f8fafc;
    border-color: #e2e8f0;
}

.page-number.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.page-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    color: #94a3b8;
}

/* Modal de suppression */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 2000;
    align-items: center;
    justify-content: center;
}

.modal.show {
    display: flex;
}

.modal-dialog {
    background: white;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    overflow: hidden;
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    padding: 20px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
    display: flex;
    align-items: center;
}

.modal-close {
    width: 36px;
    height: 36px;
    border: none;
    background: #e2e8f0;
    border-radius: 6px;
    color: #64748b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.modal-close:hover {
    background: #cbd5e1;
    color: #475569;
}

.modal-body {
    padding: 30px;
    text-align: center;
}

.warning-icon {
    width: 80px;
    height: 80px;
    background: #fee2e2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: #dc2626;
    font-size: 32px;
}

.modal-body h4 {
    font-size: 18px;
    color: #1e293b;
    margin-bottom: 15px;
}

.modal-body p {
    color: #64748b;
    line-height: 1.6;
}

.modal-footer {
    padding: 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
}

.btn-secondary {
    padding: 10px 20px;
    background: #e2e8f0;
    border: none;
    border-radius: 6px;
    color: #475569;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-secondary:hover {
    background: #cbd5e1;
}

.btn-danger {
    padding: 10px 20px;
    background: #dc2626;
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    transition: all 0.2s;
}

.btn-danger:hover {
    background: #b91c1c;
}

/* Responsive */
@media (max-width: 1200px) {
    .stats-cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .header-stats {
        justify-content: center;
    }
    
    .stat-divider {
        display: none;
    }
    
    .table-controls {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-container {
        min-width: 100%;
    }
    
    .table-filters {
        width: 100%;
        justify-content: center;
    }
    
    .pagination-container {
        flex-direction: column;
        align-items: stretch;
        text-align: center;
    }
    
    .stats-cards {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .page-header {
        padding: 20px;
    }
    
    .page-title {
        font-size: 24px;
    }
    
    .patient-info {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .action-buttons {
        flex-wrap: wrap;
        justify-content: center;
    }
}
</style>

<script>
// Variables globales
let patientToDelete = null;

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Recherche en temps réel
    const searchInput = document.getElementById('patientSearch');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(filterPatients, 300));
    }
    
    // Auto-fermer les alertes après 5 secondes
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.animation = 'slideOutRight 0.3s ease-out forwards';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
});

// Filtrage des patients
function filterPatients() {
    const searchTerm = document.getElementById('patientSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.patient-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}

// Filtres par type
function filterByType(type) {
    if (type === 'all') {
        document.querySelectorAll('.patient-row').forEach(row => {
            row.style.display = '';
        });
        return;
    }
    
    document.querySelectorAll('.patient-row').forEach(row => {
        const rowType = row.dataset.type;
        row.style.display = rowType === type ? '' : 'none';
    });
}

// Filtres par statut
function filterByStatus(status) {
    if (status === 'all') {
        document.querySelectorAll('.patient-row').forEach(row => {
            row.style.display = '';
        });
        return;
    }
    
    document.querySelectorAll('.patient-row').forEach(row => {
        const rowStatus = row.dataset.status;
        row.style.display = rowStatus === status ? '' : 'none';
    });
}

// Confirmer la suppression d'un patient
function confirmDeletePatient(patientId, patientName) {
    patientToDelete = patientId;
    document.getElementById('deletePatientName').textContent = 
        `Supprimer ${patientName} ?`;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    patientToDelete = null;
}

// Événement de suppression
document.getElementById('confirmDeleteBtn')?.addEventListener('click', function() {
    if (!patientToDelete) return;
    
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    
    fetch(`/patients/${patientToDelete}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': token,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (response.ok) {
            window.location.reload();
        } else {
            alert('Erreur lors de la suppression');
            closeDeleteModal();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Erreur de connexion');
        closeDeleteModal();
    });
});

// Utilitaires
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Animation slideOutRight
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
</script>
@endsection