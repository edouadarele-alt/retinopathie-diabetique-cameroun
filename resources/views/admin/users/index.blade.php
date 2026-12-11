@extends('layouts.admin')

@section('title', 'Gestion des utilisateurs')

@section('content')
<div class="users-management">
    <div class="page-header">
        <div>
            <h1>Gestion des utilisateurs</h1>
            <p>Gérez les comptes utilisateurs et leurs droits d'accès</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un utilisateur
        </a>
    </div>

    <!-- Filtres -->
    <div class="filters">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filter-form">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Rechercher..." value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <select name="role">
                    <option value="">Tous les rôles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                            {{ $role->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <select name="status">
                    <option value="">Tous les statuts</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-filter">
                <i class="fas fa-filter"></i> Filtrer
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-reset">
                <i class="fas fa-undo"></i> Réinitialiser
            </a>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- Liste des utilisateurs -->
    <div class="users-table">
        <table>
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Inscrit le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="user-info">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="avatar">
                            @else
                                <div class="avatar-placeholder">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                            <span>{{ $user->name }}</span>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="role-badge role-{{ $user->role->name ?? 'none' }}">
                            {{ $user->role->display_name ?? 'Aucun rôle' }}
                        </span>
                    </td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>
                        <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-view" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-edit" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if(auth()->id() !== $user->id)
                                <button onclick="toggleStatus({{ $user->id }})" class="btn btn-sm btn-toggle" title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                    <i class="fas {{ $user->is_active ? 'fa-times' : 'fa-check' }}"></i>
                                </button>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="delete-form" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-delete" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>Aucun utilisateur trouvé</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $users->links() }}
        </div>
    </div>
</div>

<style>
    .users-management {
        padding: 20px;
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
        font-size: 24px;
        color: #1a202c;
        margin: 0;
    }

    .page-header p {
        color: #718096;
        margin: 5px 0 0 0;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
    }

    .filters {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .filter-form {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-filter,
    .btn-reset {
        padding: 10px 20px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-filter {
        background: #4a5568;
        color: white;
    }

    .btn-filter:hover {
        background: #2d3748;
        color: white;
    }

    .btn-reset {
        background: #e2e8f0;
        color: #4a5568;
    }

    .btn-reset:hover {
        background: #cbd5e0;
        color: #2d3748;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #c6f6d5;
        color: #276749;
        border: 1px solid #9ae6b4;
    }

    .alert-error {
        background: #fed7d7;
        color: #9b2c2c;
        border: 1px solid #feb2b2;
    }

    .users-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .users-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .users-table th {
        text-align: left;
        padding: 15px;
        background: #f7fafc;
        color: #4a5568;
        font-weight: 600;
        font-size: 14px;
        border-bottom: 2px solid #e2e8f0;
    }

    .users-table td {
        padding: 15px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .users-table tr:hover {
        background: #f7fafc;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        object-fit: cover;
    }

    .avatar-placeholder {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
    }

    .role-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .role-admin {
        background: #fed7d7;
        color: #9b2c2c;
    }

    .role-doctor {
        background: #bee3f8;
        color: #2a69ac;
    }

    .role-secretary {
        background: #c6f6d5;
        color: #276749;
    }

    .role-viewer {
        background: #e2e8f0;
        color: #4a5568;
    }

    .role-none {
        background: #fefcbf;
        color: #975a16;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-badge.active {
        background: #c6f6d5;
        color: #276749;
    }

    .status-badge.inactive {
        background: #fed7d7;
        color: #9b2c2c;
    }

    .actions {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .btn-sm {
        padding: 5px 10px;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
        font-size: 13px;
        transition: all 0.2s;
    }

    .btn-view {
        background: #bee3f8;
        color: #2a69ac;
    }

    .btn-view:hover {
        background: #90cdf4;
    }

    .btn-edit {
        background: #fefcbf;
        color: #975a16;
    }

    .btn-edit:hover {
        background: #f6e05e;
    }

    .btn-toggle {
        background: #e2e8f0;
        color: #4a5568;
    }

    .btn-toggle:hover {
        background: #cbd5e0;
    }

    .btn-delete {
        background: #fed7d7;
        color: #9b2c2c;
    }

    .btn-delete:hover {
        background: #feb2b2;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #718096;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 10px;
        opacity: 0.5;
    }

    .empty-state p {
        margin: 0;
    }

    .pagination {
        padding: 15px;
        display: flex;
        justify-content: center;
    }

    .pagination nav {
        display: flex;
        gap: 5px;
    }

    .pagination a,
    .pagination span {
        padding: 8px 15px;
        border-radius: 6px;
        text-decoration: none;
        color: #4a5568;
        background: #f7fafc;
        border: 1px solid #e2e8f0;
    }

    .pagination a:hover {
        background: #edf2f7;
    }

    .pagination .active span {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .filter-form {
            flex-direction: column;
        }

        .filter-group {
            min-width: 100%;
        }

        .users-table {
            overflow-x: auto;
        }

        .actions {
            flex-wrap: wrap;
        }
    }
</style>

<script>
function toggleStatus(userId) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut de cet utilisateur ?')) {
        fetch(`/admin/users/${userId}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        }).then(response => {
            if (response.ok) {
                location.reload();
            } else {
                alert('Une erreur est survenue.');
            }
        });
    }
}
</script>
@endsection