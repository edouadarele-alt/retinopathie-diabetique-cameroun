@extends('layouts.dashboard')

@section('title', 'Gestion des Administrateurs - LumiEyes')

@section('breadcrumb')
    <span class="active">Administrateurs</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Gestion des Administrateurs</h1>
        <p class="page-subtitle">Gérez les administrateurs du système</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvel administrateur
        </a>
    </div>
</div>

<!-- Statistiques -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <i class="fas fa-users-cog"></i>
        </div>
        <div class="stat-number">{{ $stats['total'] }}</div>
        <div class="stat-label">Total administrateurs</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="stat-number">{{ $stats['active'] }}</div>
        <div class="stat-label">Actifs</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
            <i class="fas fa-user-times"></i>
        </div>
        <div class="stat-number">{{ $stats['inactive'] }}</div>
        <div class="stat-label">Inactifs</div>
    </div>
</div>

<!-- Filtres -->
<div class="filters-bar">
    <form method="GET" action="{{ route('admin.admins.index') }}" class="filters-form">
        <div class="filter-group">
            <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}" class="filter-input">
        </div>
        <div class="filter-group">
            <select name="status" class="filter-select">
                <option value="">Tous les statuts</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
            </select>
        </div>
        <button type="submit" class="btn btn-filter">
            <i class="fas fa-filter"></i> Filtrer
        </button>
        <a href="{{ route('admin.admins.index') }}" class="btn btn-clear">
            <i class="fas fa-times"></i> Effacer
        </a>
    </form>
</div>

<!-- Liste des administrateurs -->
<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Téléphone</th>
                <th>Statut</th>
                <th>Date d'inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($admins as $admin)
            <tr>
                <td>
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ strtoupper(substr($admin->name, 0, 2)) }}
                        </div>
                        <span class="user-name">{{ $admin->name }}</span>
                    </div>
                </td>
                <td>{{ $admin->email }}</td>
                <td>
                    <span class="role-badge admin">
                        <i class="fas fa-crown"></i> {{ $admin->role_display ?? 'Administrateur' }}
                    </span>
                </td>
                <td>{{ $admin->phone ?? '-' }}</td>
                <td>
                    <span class="status-badge {{ $admin->is_active ? 'active' : 'inactive' }}">
                        {{ $admin->is_active ? 'Actif' : 'Inactif' }}
                    </span>
                </td>
                <td>{{ $admin->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('admin.admins.show', $admin->id) }}" class="btn-action view" title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if(auth()->id() != $admin->id)
                            <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn-action edit" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="#" onclick="toggleAdminStatus({{ $admin->id }}, '{{ $admin->name }}')" class="btn-action {{ $admin->is_active ? 'deactivate' : 'activate' }}" title="{{ $admin->is_active ? 'Désactiver' : 'Activer' }}">
                                <i class="fas fa-{{ $admin->is_active ? 'pause' : 'play' }}"></i>
                            </a>
                            <a href="#" onclick="deleteAdmin({{ $admin->id }}, '{{ $admin->name }}')" class="btn-action delete" title="Supprimer">
                                <i class="fas fa-trash"></i>
                            </a>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">
                    <div class="empty-state">
                        <i class="fas fa-users-cog"></i>
                        <p>Aucun administrateur trouvé</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="pagination-container">
        {{ $admins->links() }}
    </div>
</div>

<!-- Modal de confirmation -->
<div id="confirmModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmation</h3>
            <button class="modal-close" onclick="closeConfirmModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p id="confirmMessage">Êtes-vous sûr de vouloir effectuer cette action ?</p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeConfirmModal()">Annuler</button>
            <button id="confirmActionBtn" class="btn btn-danger">Confirmer</button>
        </div>
    </div>
</div>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    
    .page-subtitle {
        color: #64748b;
        margin-top: 0.25rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        text-align: center;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        color: white;
        font-size: 1.25rem;
    }
    
    .stat-number {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
    }
    
    .filters-bar {
        background: white;
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    
    .filters-form {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .filter-input,
    .filter-select {
        padding: 0.5rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.875rem;
        min-width: 200px;
    }
    
    .filter-input:focus,
    .filter-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .btn-filter {
        background: #667eea;
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        border: none;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-filter:hover {
        background: #5a6fd6;
    }
    
    .btn-clear {
        background: #e2e8f0;
        color: #475569;
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        border: none;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .btn-clear:hover {
        background: #cbd5e1;
    }
    
    .table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    
    .table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .table th {
        background: #f8fafc;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #475569;
        font-size: 0.8125rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .table td {
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.875rem;
        color: #1e293b;
    }
    
    .table tr:hover td {
        background: #f8fafc;
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    .user-name {
        font-weight: 500;
    }
    
    .role-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .role-badge.admin {
        background: #ede9fe;
        color: #6d28d9;
    }
    
    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .status-badge.active {
        background: #d1fae5;
        color: #059669;
    }
    
    .status-badge.inactive {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .actions {
        display: flex;
        gap: 0.5rem;
    }
    
    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }
    
    .btn-action.view {
        background: #dbeafe;
        color: #1d4ed8;
    }
    
    .btn-action.view:hover {
        background: #bfdbfe;
    }
    
    .btn-action.edit {
        background: #d1fae5;
        color: #059669;
    }
    
    .btn-action.edit:hover {
        background: #a7f3d0;
    }
    
    .btn-action.deactivate {
        background: #fef3c7;
        color: #d97706;
    }
    
    .btn-action.deactivate:hover {
        background: #fde68a;
    }
    
    .btn-action.activate {
        background: #dbeafe;
        color: #2563eb;
    }
    
    .btn-action.activate:hover {
        background: #bfdbfe;
    }
    
    .btn-action.delete {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .btn-action.delete:hover {
        background: #fecaca;
    }
    
    .empty-state {
        padding: 3rem;
        text-align: center;
        color: #94a3b8;
    }
    
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }
    
    .pagination-container {
        padding: 1rem;
        border-top: 1px solid #e2e8f0;
    }
    
    .pagination-container nav {
        display: flex;
        justify-content: center;
    }
    
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.5);
        align-items: center;
        justify-content: center;
    }
    
    .modal.show {
        display: flex;
    }
    
    .modal-content {
        background: white;
        border-radius: 16px;
        max-width: 500px;
        width: 90%;
        overflow: hidden;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .modal-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .modal-header h3 {
        margin: 0;
        font-size: 1.125rem;
        color: #1e293b;
    }
    
    .modal-close {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #94a3b8;
    }
    
    .modal-close:hover {
        color: #475569;
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .modal-footer {
        padding: 1.5rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }
    
    .btn-secondary {
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: white;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-secondary:hover {
        background: #f8fafc;
    }
    
    .btn-danger {
        padding: 0.5rem 1.5rem;
        border-radius: 8px;
        border: none;
        background: #ef4444;
        color: white;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-danger:hover {
        background: #dc2626;
    }
    
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filters-form {
            flex-direction: column;
        }
        
        .filter-input,
        .filter-select {
            width: 100%;
            min-width: unset;
        }
        
        .table {
            font-size: 0.8125rem;
        }
        
        .table th,
        .table td {
            padding: 0.75rem;
        }
        
        .actions {
            flex-wrap: wrap;
        }
    }
</style>

<script>
let confirmCallback = null;

function toggleAdminStatus(id, name) {
    const action = document.querySelector(`.btn-action[data-id="${id}"]`)?.classList.contains('deactivate') ? 'désactiver' : 'activer';
    document.getElementById('confirmMessage').textContent = `Êtes-vous sûr de vouloir ${action} l'administrateur "${name}" ?`;
    document.getElementById('confirmModal').classList.add('show');
    
    confirmCallback = function() {
        window.location.href = `{{ route('admin.admins.toggle-status', '') }}/${id}`;
    };
}

function deleteAdmin(id, name) {
    document.getElementById('confirmMessage').textContent = `Êtes-vous sûr de vouloir supprimer l'administrateur "${name}" ? Cette action est irréversible.`;
    document.getElementById('confirmModal').classList.add('show');
    
    confirmCallback = function() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `{{ route('admin.admins.destroy', '') }}/${id}`;
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    };
}

function closeConfirmModal() {
    document.getElementById('confirmModal').classList.remove('show');
    confirmCallback = null;
}

document.getElementById('confirmActionBtn').addEventListener('click', function() {
    if (confirmCallback) {
        confirmCallback();
    }
    closeConfirmModal();
});

// Fermer le modal en cliquant à l'extérieur
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeConfirmModal();
    }
});
</script>
@endsection