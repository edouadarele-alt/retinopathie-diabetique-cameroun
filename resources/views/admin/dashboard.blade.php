@extends('layouts.dashboard')

@section('title', 'Tableau de bord - LumiEyes')

@section('breadcrumb')
    <span class="active">Tableau de bord</span>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left">
            <h1 class="page-title">Tableau de bord</h1>
            <p class="page-subtitle">Vue d'ensemble de l'activité de dépistage</p>
        </div>
    </div>

    <!-- Dashboard Actions -->
    <div class="dashboard-actions">
        <a href="{{ route('new-diagnostic') }}" class="action-btn">
            <i class="fas fa-plus"></i>
            <span>Nouveau diagnostic</span>
        </a>
        <a href="{{ route('patients.index') }}" class="action-btn secondary">
            <i class="fas fa-eye"></i>
            <span>Voir les patients</span>
        </a>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <!-- Carte Total Patients -->
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Total Patients</h3>
                <div class="stat-icon">
                    <i class="fas fa-user-injured"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalPatients ?? '0' }}</div>
            <p class="stat-description">Patients enregistrés</p>
            @if(isset($patientTrend))
                <div class="stat-trend {{ $patientTrend >= 0 ? 'trend-up' : 'trend-down' }}">
                    <i class="fas fa-arrow-{{ $patientTrend >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($patientTrend) }}% vs dernier</span>
                </div>
            @endif
        </div>
        
        <!-- Carte Diagnostics -->
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Diagnostics</h3>
                <div class="stat-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalAnalyses ?? '0' }}</div>
            <p class="stat-description">Analyses effectuées</p>
            @if(isset($analysisTrend))
                <div class="stat-trend {{ $analysisTrend >= 0 ? 'trend-up' : 'trend-down' }}">
                    <i class="fas fa-arrow-{{ $analysisTrend >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($analysisTrend) }}% vs dernier</span>
                </div>
            @endif
        </div>
        
        <!-- Carte RAPPORT (modifiée comme les autres) -->
        <div class="stat-card">
            <div class="stat-header">
                <h3 class="stat-title">Rapports</h3>
                <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                    <i class="fas fa-file-pdf"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalReports ?? '0' }}</div>
            <p class="stat-description">Rapports générés</p>
            @if(isset($reportsTrend))
                <div class="stat-trend {{ $reportsTrend >= 0 ? 'trend-up' : 'trend-down' }}">
                    <i class="fas fa-arrow-{{ $reportsTrend >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($reportsTrend) }}% vs dernier</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Diagnostics récents Section -->
        <div class="section-card">
            <div class="section-header">
                <h2 class="section-title">Diagnostics récents</h2>
                <a href="{{ route('analyses.recent') }}" class="action-btn secondary">
                    <i class="fas fa-arrow-right"></i>
                    <span>Voir tout</span>
                </a>
            </div>
            @if(isset($recentAnalyses) && $recentAnalyses->count() > 0)
                <div class="recent-list">
                    @foreach($recentAnalyses->take(5) as $analysis)
                        <div class="recent-item">
                            <div class="patient-info">
                                <div class="patient-avatar">
                                    @php
                                        $patient = $analysis->consultation->patient ?? null;
                                        if($patient) {
                                            $initials = '';
                                            $nameParts = explode(' ', $patient->nom ?? '');
                                            foreach($nameParts as $part) {
                                                $initials .= strtoupper(substr($part, 0, 1));
                                            }
                                            echo $initials ?: 'NN';
                                        } else {
                                            echo 'NN';
                                        }
                                    @endphp
                                </div>
                                <div class="patient-details">
                                    <div class="patient-name">
                                        {{ $patient->nom ?? 'Non spécifié' }} {{ $patient->prenom ?? '' }}
                                    </div>
                                    <div class="patient-date">{{ $analysis->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                            </div>
                            <div class="diagnosis-info">
                                <div class="diagnosis-grade">Grade {{ $analysis->grade_retinopathie ?? 'N/A' }}</div>
                                <span class="diagnosis-status {{ $analysis->validation_medecin ? 'status-completed' : 'status-pending' }}">
                                    {{ $analysis->validation_medecin ? 'Validé' : 'En attente' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-data">
                    <i class="fas fa-clipboard-list"></i>
                    <p>Aucun diagnostic récent</p>
                </div>
            @endif
        </div>

        <!-- Répartition des diagnostics Section -->
        <div class="section-card">
            <div class="section-header">
                <h2 class="section-title">Répartition des diagnostics</h2>
                <button class="action-btn secondary" onclick="exportChart()" id="exportBtn">
                    <i class="fas fa-download"></i>
                    <span>Exporter</span>
                </button>
            </div>
            <div class="chart-container">
                <canvas id="diagnosisChart"></canvas>
                <div class="chart-loading" id="chartLoading">
                    <i class="fas fa-chart-pie fa-spin"></i>
                    <div>Chargement du graphique...</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Styles pour le contenu du dashboard */
    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1E2142;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
    }
    
    .page-subtitle {
        font-size: 0.95rem;
        color: #64748b;
        font-weight: 400;
        margin-bottom: 0;
    }
    
    /* Dashboard Actions */
    .dashboard-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }
    
    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        font-size: 0.875rem;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        flex-shrink: 0;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    }
    
    .action-btn.secondary {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
        box-shadow: none;
    }
    
    .action-btn.secondary:hover {
        background: #667eea;
        color: white;
    }
    
    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        min-height: 140px;
        display: flex;
        flex-direction: column;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2);
    }
    
    /* Bordure rouge pour la carte Rapports */
    .stat-card:nth-child(3)::before {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(102, 126, 234, 0.1);
    }
    
    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
    }
    
    .stat-title {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }
    
    .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        color: white;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 3px 6px rgba(102, 126, 234, 0.3);
    }
    
    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1E2142;
        margin: auto 0 0.25rem 0;
        line-height: 1.2;
    }
    
    .stat-description {
        font-size: 0.75rem;
        color: #94a3b8;
        margin-bottom: 0.5rem;
    }
    
    .stat-trend {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.75rem;
        margin-top: auto;
        font-weight: 500;
    }
    
    .trend-up {
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        padding: 0.15rem 0.35rem;
        border-radius: 4px;
    }
    
    .trend-down {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.1);
        padding: 0.15rem 0.35rem;
        border-radius: 4px;
    }
    
    /* Content Grid */
    .content-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    
    .section-card {
        background: white;
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        transition: all 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .section-card:hover {
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    }
    
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        flex-shrink: 0;
    }
    
    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1E2142;
        margin: 0;
    }
    
    .recent-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        flex: 1;
    }
    
    .recent-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem;
        background: #f8fafc;
        border-radius: 8px;
        transition: all 0.2s;
    }
    
    .recent-item:hover {
        background: linear-gradient(135deg, #f6f8ff 0%, #f0f4ff 100%);
        transform: translateX(3px);
    }
    
    .patient-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .patient-avatar {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.75rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }
    
    .patient-details {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    
    .patient-name {
        font-weight: 600;
        color: #1E2142;
        font-size: 0.875rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .patient-date {
        font-size: 0.7rem;
        color: #94a3b8;
    }
    
    .diagnosis-info {
        text-align: right;
        flex-shrink: 0;
        margin-left: 0.5rem;
    }
    
    .diagnosis-grade {
        font-weight: 600;
        margin-bottom: 0.125rem;
        color: #1E2142;
        font-size: 0.875rem;
    }
    
    .diagnosis-status {
        font-size: 0.7rem;
        padding: 0.15rem 0.5rem;
        border-radius: 10px;
        display: inline-block;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .status-pending {
        background: linear-gradient(135deg, #fff9db 0%, #fff3bf 100%);
        color: #5c3c00;
        border: 1px solid #ffd43b;
    }
    
    .status-completed {
        background: linear-gradient(135deg, #d3f9d8 0%, #b2f2bb 100%);
        color: #0b6e2e;
        border: 1px solid #51cf66;
    }
    
    /* Chart Container */
    .chart-container {
        height: 250px;
        position: relative;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .chart-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #94a3b8;
        z-index: 1;
    }
    
    .chart-loading i {
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .chart-loading div {
        font-size: 0.875rem;
    }
    
    .no-data {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        color: #94a3b8;
        flex: 1;
    }
    
    .no-data i {
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }
    
    .no-data p {
        font-size: 0.875rem;
    }
    
    /* ===== RESPONSIVE STYLES ===== */
    
    /* Tablettes (768px - 1024px) */
    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
        }
        
        .content-grid {
            gap: 1rem;
        }
        
        .stat-card {
            padding: 1rem;
            min-height: 130px;
        }
        
        .section-card {
            padding: 1rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
        }
        
        .page-title {
            font-size: 1.5rem;
        }
    }
    
    /* Tablettes en mode portrait (≤ 768px) */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .dashboard-actions {
            flex-direction: column;
        }
        
        .action-btn {
            width: 100%;
            justify-content: center;
        }
        
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }
        
        .action-btn.secondary {
            align-self: flex-end;
        }
        
        .page-title {
            font-size: 1.25rem;
        }
    }
    
    /* Téléphones (≤ 576px) */
    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-card {
            min-height: 120px;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .section-title {
            font-size: 1rem;
        }
        
        .chart-container {
            height: 220px;
        }
        
        .recent-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .diagnosis-info {
            text-align: left;
            margin-left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    }
    
    /* Petits téléphones (≤ 480px) */
    @media (max-width: 480px) {
        .stat-value {
            font-size: 1.25rem;
        }
        
        .stat-icon {
            width: 32px;
            height: 32px;
            font-size: 0.75rem;
        }
        
        .action-btn {
            padding: 0.625rem 1rem;
            font-size: 0.75rem;
        }
        
        .patient-name {
            font-size: 0.75rem;
        }
        
        .patient-avatar {
            width: 28px;
            height: 28px;
            font-size: 0.625rem;
        }
    }
    
    /* Très petits écrans (≤ 360px) */
    @media (max-width: 360px) {
        .stat-card {
            padding: 0.875rem;
        }
        
        .section-card {
            padding: 0.875rem;
        }
        
        .page-title {
            font-size: 1.125rem;
        }
        
        .page-subtitle {
            font-size: 0.875rem;
        }
    }
    
    .fa-spin {
        animation: fa-spin 1s infinite linear;
    }
    
    @keyframes fa-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initializeChart();
        
        document.getElementById('exportBtn')?.addEventListener('click', function(e) {
            exportChart();
        });
        
        document.querySelector('.action-btn[href*="new-diagnostic"]')?.addEventListener('click', function(e) {
            setTimeout(() => {
                if (typeof window.addNotification === 'function') {
                    window.addNotification('Nouveau diagnostic créé avec succès', 'success');
                }
            }, 1000);
        });
    });

    function initializeChart() {
        const ctx = document.getElementById('diagnosisChart');
        if (!ctx) return;
        
        const loadingElement = document.getElementById('chartLoading');
        
        const diagnosisData = {
            labels: ['R0', 'R1', 'R2', 'R3', 'R4'],
            datasets: [{
                data: [
                    {{ $distribution['R0'] ?? 0 }},
                    {{ $distribution['R1'] ?? 0 }},
                    {{ $distribution['R2'] ?? 0 }},
                    {{ $distribution['R3'] ?? 0 }},
                    {{ $distribution['R4'] ?? 0 }}
                ],
                backgroundColor: [
                    '#10b981',
                    '#3b82f6',
                    '#f59e0b',
                    '#f97316',
                    '#ef4444'
                ],
                borderWidth: 1,
                borderColor: '#fff'
            }]
        };
        
        const chart = new Chart(ctx.getContext('2d'), {
            type: 'doughnut',
            data: diagnosisData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 12,
                            usePointStyle: true,
                            font: {
                                size: 10
                            },
                            boxWidth: 8
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        
        if (loadingElement) {
            loadingElement.style.display = 'none';
        }
        
        window.addEventListener('resize', function() {
            chart.resize();
        });
    }

    function exportChart() {
        const canvas = document.getElementById('diagnosisChart');
        if (!canvas) return;
        
        const link = document.createElement('a');
        link.download = 'repartition-diagnostics-' + new Date().toISOString().split('T')[0] + '.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
        
        if (typeof window.addNotification === 'function') {
            window.addNotification('Graphique exporté avec succès', 'success');
        }
    }
</script>
@endpush