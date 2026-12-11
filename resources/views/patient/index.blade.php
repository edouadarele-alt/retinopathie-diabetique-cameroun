@extends('layouts.dashboard')

@section('title', 'Patients - LumiEyes')

@section('breadcrumb')
    Patients
@endsection

@section('content')
<div class="patients-container">
    <!-- En-tête -->
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" style="display: inline-block; margin-right: 10px;">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                Gestion des Patients
            </h1>
            <p class="page-description">Consultez et gérez vos patients diabétiques</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn-add-patient">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
            </svg>
            Ajouter un patient
        </a>
    </div>

    <!-- Messages flash -->
    @if(session('success'))
    <div class="alert alert-success">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
        </svg>
        {{ session('success') }}
        <button class="alert-close" onclick="this.parentElement.remove()">✕</button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
        </svg>
        {{ session('error') }}
        <button class="alert-close" onclick="this.parentElement.remove()">✕</button>
    </div>
    @endif

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ $totalPatients ?? 0 }}</h3>
                <p>Patients totaux</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ $patients->where('status', 'actif')->count() }}</h3>
                <p>Patients actifs</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ $patients->where('type_diabete', 'Type 1')->count() }}</h3>
                <p>Diabète Type 1</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ $patients->where('type_diabete', 'Type 2')->count() }}</h3>
                <p>Diabète Type 2</p>
            </div>
        </div>
    </div>

    <!-- Barre de recherche et filtres -->
    <div class="search-filters-wrapper">
        <div class="search-box">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="search-icon">
                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
            </svg>
            <input type="text" id="patientSearch" placeholder="Rechercher un patient..." autocomplete="off">
        </div>
        <div class="filter-buttons">
            <button class="btn-filter" onclick="toggleFilters()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/>
                </svg>
                Filtrer
            </button>
            <button class="btn-export" onclick="exportPatients()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/>
                </svg>
                Exporter
            </button>
        </div>
    </div>

    <!-- Panneau de filtres -->
    <div id="filtersSection" class="filters-panel" style="display: none;">
        <div class="filters-grid">
            <div class="filter-group">
                <label>Type de diabète</label>
                <select id="filterType" class="filter-select">
                    <option value="">Tous les types</option>
                    <option value="Type 1">Type 1</option>
                    <option value="Type 2">Type 2</option>
                    <option value="Gestationnel">Gestationnel</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Statut</label>
                <select id="filterStatus" class="filter-select">
                    <option value="">Tous les statuts</option>
                    <option value="actif">Actif</option>
                    <option value="inactif">Inactif</option>
                    <option value="suivi">En suivi</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Date d'inscription</label>
                <input type="date" id="filterDate" class="filter-input">
            </div>
            <div class="filter-group filter-actions">
                <button class="btn-apply" onclick="applyFilters()">Appliquer</button>
                <button class="btn-reset" onclick="resetFilters()">Réinitialiser</button>
            </div>
        </div>
    </div>

    <!-- Tableau responsive des patients -->
    <div class="table-wrapper">
        <div class="table-responsive">
            <table class="patients-table" id="patientsTable">
                <thead>
                    <tr>
                        <th>Code Patient</th>
                        <th>Patient</th>
                        <th>Âge</th>
                        <th>Téléphone</th>
                        <th>Type Diabète</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        function calculateAgePatient($birthDate) {
                            if (!$birthDate) return null;
                            try {
                                $age = \Carbon\Carbon::parse($birthDate)->diffInYears(now());
                                return $age >= 0 ? (int) $age : 0;
                            } catch (\Exception $e) {
                                return null;
                            }
                        }
                    @endphp
                    
                    @foreach($patients as $patient)
                    @php
                        $age = calculateAgePatient($patient->date_naissance);
                        $status = $patient->status ?? 'actif';
                        $type = $patient->type_diabete ?? 'Non spécifié';
                    @endphp
                    <tr class="patient-row" data-type="{{ $type }}" data-status="{{ $status }}" data-id="{{ $patient->id }}">
                        <td data-label="Code Patient">
                            <span class="patient-code">{{ $patient->code_patient ?? 'PAT' . str_pad($patient->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td data-label="Patient">
                            <div class="patient-info">
                                <div class="patient-avatar">
                                    {{ strtoupper(substr($patient->prenom, 0, 1)) }}{{ strtoupper(substr($patient->nom, 0, 1)) }}
                                </div>
                                <div class="patient-details">
                                    <strong>{{ $patient->prenom }} {{ $patient->nom }}</strong>
                                    <small>{{ $patient->email ?? 'Pas d\'email' }}</small>
                                </div>
                            </div>
                        </td>
                        <td data-label="Âge">{{ $age ?? '-' }} ans</td>
                        <td data-label="Téléphone">{{ $patient->telephone ?? '-' }}</td>
                        <td data-label="Type Diabète">
                            <span class="diabete-badge type-{{ strtolower(str_replace(' ', '-', $type)) }}">
                                {{ $type }}
                            </span>
                        </td>
                        <td data-label="Statut">
                            <span class="status-badge status-{{ $status }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td data-label="Actions">
                            <div class="action-buttons">
                                <a href="{{ route('patients.show', $patient->id) }}" class="action-btn view" title="Voir">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/>
                                        <path d="M12 9c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('patients.edit', $patient->id) }}" class="action-btn edit" title="Modifier">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('patients.nouvelle-analyse', $patient->id) }}" class="action-btn analyze" title="Diagnostic IA">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                                    </svg>
                                </a>
                                <button class="action-btn delete" onclick="confirmDelete({{ $patient->id }}, '{{ addslashes($patient->prenom . ' ' . $patient->nom) }}')" title="Supprimer">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach

                    @if($patients->isEmpty())
                    <tr class="empty-row">
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                    </svg>
                                </div>
                                <h3>Aucun patient</h3>
                                <p>Commencez par ajouter votre premier patient</p>
                                <a href="{{ route('patients.create') }}" class="btn-add-first">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                                    </svg>
                                    Ajouter un patient
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($patients, 'hasPages') && $patients->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Affichage de {{ $patients->firstItem() }} à {{ $patients->lastItem() }} sur {{ $patients->total() }} patients
            </div>
            <div class="pagination-links">
                {{ $patients->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal de suppression -->
<div id="deleteModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>⚠️ Confirmer la suppression</h3>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <div class="modal-body">
            <div class="warning-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                </svg>
            </div>
            <h4 id="deletePatientName"></h4>
            <p>Êtes-vous sûr de vouloir supprimer ce patient ? Cette action est irréversible et supprimera également toutes ses analyses associées.</p>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeModal()">Annuler</button>
            <button class="btn-danger" id="confirmDeleteBtn">Supprimer définitivement</button>
        </div>
    </div>
</div>

<style>
/* ===== STYLES COMPLETS RESPONSIFS - TOUS TERMINAUX ===== */
* {
    box-sizing: border-box;
}

.patients-container {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
    width: 100%;
}

/* En-tête */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 30px;
    background: white;
    padding: 20px 25px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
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
    color: #64748b;
    margin: 5px 0 0 0;
    font-size: 14px;
}

.btn-add-patient {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-add-patient:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102,126,234,0.3);
}

/* Alertes */
.alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    position: relative;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border-left: 4px solid #10b981;
}

.alert-danger {
    background: #fee2e2;
    color: #dc2626;
    border-left: 4px solid #ef4444;
}

.alert-close {
    margin-left: auto;
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
    color: inherit;
    opacity: 0.7;
}

.alert-close:hover {
    opacity: 1;
}

/* Statistiques */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-icon {
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
}

.stat-content h3 {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.stat-content p {
    color: #64748b;
    font-size: 13px;
    margin: 5px 0 0 0;
}

/* Recherche et filtres */
.search-filters-wrapper {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.search-box {
    position: relative;
    flex: 1;
    min-width: 250px;
}

.search-box .search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
}

.search-box input {
    width: 100%;
    padding: 12px 16px 12px 40px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    background: white;
    transition: all 0.2s;
}

.search-box input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

.filter-buttons {
    display: flex;
    gap: 10px;
}

.btn-filter, .btn-export {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0 20px;
    height: 44px;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-filter:hover, .btn-export:hover {
    background: #f8fafc;
    border-color: #667eea;
}

/* Filtres */
.filters-panel {
    background: white;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.filters-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.filter-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    font-size: 13px;
    color: #475569;
}

.filter-select, .filter-input {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    background: white;
}

.filter-actions {
    display: flex;
    gap: 10px;
    align-items: flex-end;
}

.btn-apply, .btn-reset {
    padding: 10px 20px;
    border-radius: 10px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}

.btn-apply {
    background: #667eea;
    color: white;
}

.btn-apply:hover {
    background: #5a67d8;
}

.btn-reset {
    background: #e2e8f0;
    color: #475569;
}

.btn-reset:hover {
    background: #cbd5e1;
}

/* Tableau */
.table-wrapper {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.patients-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

.patients-table th {
    text-align: left;
    padding: 16px 20px;
    background: #f8fafc;
    font-weight: 600;
    color: #475569;
    font-size: 12px;
    text-transform: uppercase;
    border-bottom: 2px solid #e2e8f0;
}

.patients-table td {
    padding: 16px 20px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.patient-row:hover {
    background: #f8fafc;
}

.patient-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.patient-avatar {
    width: 42px;
    height: 42px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 14px;
    flex-shrink: 0;
}

.patient-details strong {
    display: block;
    color: #1e293b;
    font-size: 14px;
}

.patient-details small {
    color: #64748b;
    font-size: 12px;
}

.patient-code {
    font-family: monospace;
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
    display: inline-block;
}

/* Badges */
.diabete-badge, .status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.type-type-1 { background: #dbeafe; color: #1e40af; }
.type-type-2 { background: #f3e8ff; color: #7c3aed; }
.type-gestationnel { background: #fce7f3; color: #be185d; }
.type-non-spécifié { background: #f3f4f6; color: #4b5563; }

.status-actif { background: #d1fae5; color: #065f46; }
.status-inactif { background: #fee2e2; color: #dc2626; }
.status-suivi { background: #dbeafe; color: #1e40af; }
.status-urgent { background: #fef3c7; color: #d97706; }

/* Actions */
.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.action-btn {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    transition: all 0.2s;
    color: #475569;
}

.action-btn.view:hover { background: #10b981; border-color: #10b981; color: white; }
.action-btn.edit:hover { background: #3b82f6; border-color: #3b82f6; color: white; }
.action-btn.analyze:hover { background: #8b5cf6; border-color: #8b5cf6; color: white; }
.action-btn.delete:hover { background: #ef4444; border-color: #ef4444; color: white; }

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 20px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

.pagination-info {
    font-size: 13px;
    color: #64748b;
}

.pagination-links {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.modal.show {
    display: flex;
}

.modal-dialog {
    background: white;
    border-radius: 16px;
    width: 90%;
    max-width: 450px;
    overflow: hidden;
    animation: modalFadeIn 0.2s ease;
}

@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #e2e8f0;
}

.modal-close {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

.modal-close:hover {
    background: #f1f5f9;
}

.modal-body {
    text-align: center;
    padding: 30px 20px;
}

.warning-icon {
    margin-bottom: 15px;
    color: #dc2626;
}

.modal-body h4 {
    margin-bottom: 10px;
    color: #1e293b;
}

.modal-body p {
    color: #64748b;
}

.modal-footer {
    padding: 20px;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

.btn-cancel, .btn-danger {
    padding: 10px 24px;
    border-radius: 10px;
    font-weight: 500;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}

.btn-cancel {
    background: #e2e8f0;
    color: #475569;
}

.btn-cancel:hover {
    background: #cbd5e1;
}

.btn-danger {
    background: #ef4444;
    color: white;
}

.btn-danger:hover {
    background: #dc2626;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    margin-bottom: 15px;
    color: #94a3b8;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: #1e293b;
}

.empty-state p {
    margin-bottom: 20px;
    color: #64748b;
}

.btn-add-first {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-add-first:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102,126,234,0.3);
}

/* ===== RESPONSIVE ===== */

/* Tablettes et petits écrans (768px - 1024px) */
@media (max-width: 1024px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .stat-card {
        padding: 15px;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
    }
    
    .stat-content h3 {
        font-size: 24px;
    }
}

/* Tablettes portrait (≤ 768px) */
@media (max-width: 768px) {
    .patients-container {
        padding: 15px;
    }
    
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
        padding: 15px 20px;
    }
    
    .page-title {
        font-size: 24px;
    }
    
    .page-description {
        font-size: 13px;
    }
    
    .search-filters-wrapper {
        flex-direction: column;
    }
    
    .filter-buttons {
        justify-content: stretch;
    }
    
    .btn-filter, .btn-export {
        flex: 1;
        justify-content: center;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-actions {
        flex-direction: row;
    }
    
    .pagination-wrapper {
        flex-direction: column;
        text-align: center;
    }
    
    .pagination-links {
        justify-content: center;
    }
}

/* Téléphones (≤ 576px) - Mode carte */
@media (max-width: 576px) {
    .patients-container {
        padding: 10px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .stat-card {
        padding: 12px;
    }
    
    .stat-icon {
        width: 42px;
        height: 42px;
    }
    
    .stat-content h3 {
        font-size: 22px;
    }
    
    .stat-content p {
        font-size: 12px;
    }
    
    /* Transformation du tableau en cartes */
    .patients-table thead {
        display: none;
    }
    
    .patients-table,
    .patients-table tbody,
    .patients-table tr,
    .patients-table td {
        display: block;
        width: 100%;
    }
    
    .patients-table tr {
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: white;
        padding: 0;
    }
    
    .patients-table td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .patients-table td:last-child {
        border-bottom: none;
    }
    
    .patients-table td::before {
        content: attr(data-label);
        font-weight: 700;
        color: #475569;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .patient-info {
        flex-direction: row;
        width: 100%;
    }
    
    .action-buttons {
        justify-content: flex-end;
    }
    
    .action-btn {
        width: 32px;
        height: 32px;
    }
    
    .modal-footer {
        flex-direction: column;
    }
    
    .btn-cancel, .btn-danger {
        width: 100%;
        text-align: center;
    }
}

/* Très petits téléphones (≤ 380px) */
@media (max-width: 380px) {
    .page-title {
        font-size: 20px;
    }
    
    .btn-add-patient {
        padding: 10px 16px;
        font-size: 13px;
    }
    
    .btn-add-patient svg {
        width: 16px;
        height: 16px;
    }
    
    .patient-info {
        flex-direction: column;
        text-align: center;
    }
    
    .patient-avatar {
        width: 36px;
        height: 36px;
        font-size: 12px;
    }
    
    .action-buttons {
        justify-content: center;
    }
    
    .patients-table td {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .patients-table td::before {
        margin-bottom: 4px;
    }
}

/* Grands écrans (≥ 1440px) */
@media (min-width: 1440px) {
    .patients-container {
        max-width: 1600px;
        padding: 30px;
    }
    
    .stats-grid {
        gap: 25px;
    }
    
    .stat-card {
        padding: 25px;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
    }
    
    .stat-content h3 {
        font-size: 32px;
    }
    
    .patients-table th,
    .patients-table td {
        padding: 18px 24px;
    }
}
</style>

<script>
let patientToDelete = null;

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('patientSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterTable();
        });
    }
    
    // Auto-fermeture des alertes après 5 secondes
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
});

function filterTable() {
    const searchTerm = document.getElementById('patientSearch').value.toLowerCase();
    const typeFilter = document.getElementById('filterType').value;
    const statusFilter = document.getElementById('filterStatus').value;
    const rows = document.querySelectorAll('.patient-row');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowType = (row.dataset.type || '').toLowerCase();
        const rowStatus = (row.dataset.status || '').toLowerCase();
        
        const matchesSearch = text.includes(searchTerm);
        const matchesType = !typeFilter || rowType === typeFilter.toLowerCase();
        const matchesStatus = !statusFilter || rowStatus === statusFilter.toLowerCase();
        
        row.style.display = (matchesSearch && matchesType && matchesStatus) ? '' : 'none';
    });
}

function toggleFilters() {
    const panel = document.getElementById('filtersSection');
    if (panel.style.display === 'none' || panel.style.display === '') {
        panel.style.display = 'block';
    } else {
        panel.style.display = 'none';
    }
}

function applyFilters() {
    filterTable();
}

function resetFilters() {
    document.getElementById('filterType').value = '';
    document.getElementById('filterStatus').value = '';
    document.getElementById('filterDate').value = '';
    document.getElementById('patientSearch').value = '';
    filterTable();
}

function confirmDelete(patientId, patientName) {
    patientToDelete = patientId;
    document.getElementById('deletePatientName').innerHTML = `Supprimer ${patientName} ?`;
    document.getElementById('deleteModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('deleteModal').classList.remove('show');
    document.body.style.overflow = '';
    patientToDelete = null;
}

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
            return response.json().then(data => {
                alert('Erreur: ' + (data.message || 'Impossible de supprimer ce patient'));
            });
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur de connexion. Veuillez réessayer.');
    })
    .finally(() => {
        closeModal();
    });
});

function exportPatients() {
    alert('📎 Export des patients en cours...\nCette fonctionnalité sera bientôt disponible.');
}

// Fermer la modale avec la touche Echap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('deleteModal').classList.contains('show')) {
        closeModal();
    }
});

// Click outside modal to close
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection