@extends('layouts.admin')

@section('title', 'Tableau de bord - Administration')

@section('content')
<div class="admin-dashboard">
    <div class="page-header">
        <h1>Tableau de bord administrateur</h1>
        <p>Bienvenue {{ Auth::user()->name }}</p>
    </div>

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon total-users">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['total_users'] }}</h3>
                <p>Total utilisateurs</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon admins">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['total_admins'] }}</h3>
                <p>Administrateurs</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon doctors">
                <i class="fas fa-user-md"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['total_doctors'] }}</h3>
                <p>Médecins</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon secretaries">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['total_secretaries'] }}</h3>
                <p>Secrétaires</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon active">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['active_users'] }}</h3>
                <p>Utilisateurs actifs</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon inactive">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['inactive_users'] }}</h3>
                <p>Utilisateurs inactifs</p>
            </div>
        </div>
    </div>

    <!-- Derniers utilisateurs -->
    <div class="recent-users">
        <h2>Derniers utilisateurs inscrits</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['recent_users'] as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role->display_name ?? 'Aucun rôle' }}</td>
                        <td>
                            <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                                {{ $user->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .admin-dashboard {
        padding: 20px;
    }

    .page-header {
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-size: 28px;
        color: #1a202c;
        margin: 0;
    }

    .page-header p {
        color: #718096;
        margin: 5px 0 0 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }

    .stat-icon.total-users { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-icon.admins { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-icon.doctors { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .stat-icon.secretaries { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .stat-icon.active { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
    .stat-icon.inactive { background: linear-gradient(135deg, #a8c0ff 0%, #3f2b96 100%); }

    .stat-content h3 {
        font-size: 24px;
        margin: 0;
        color: #1a202c;
    }

    .stat-content p {
        margin: 0;
        color: #718096;
        font-size: 14px;
    }

    .recent-users {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .recent-users h2 {
        font-size: 20px;
        color: #1a202c;
        margin: 0 0 20px 0;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        text-align: left;
        padding: 12px;
        background: #f7fafc;
        color: #4a5568;
        font-weight: 600;
    }

    .table td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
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

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>
@endsection