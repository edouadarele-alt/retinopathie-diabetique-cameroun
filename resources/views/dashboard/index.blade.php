@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Tableau de bord</h1>
                    <p class="text-gray-600">Bienvenue, {{ Auth::user()->name }}</p>
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                    </div>
                    
                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="card p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Patients</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalPatients }}</p>
                        <p class="text-gray-600 mt-1">Patients enregistrés</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Diagnostics</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalAnalyses }}</p>
                        <p class="text-gray-600 mt-1">Analyses effectuées</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-8">
            <div class="flex space-x-4">
                <a href="{{ route('admin.analyses.index') }}" class="btn-primary">
                    <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    Voir toutes les analyses
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">
                    <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V17h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-1 .05 1.16.84 2 1.87 2 3.45V17h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                    Gérer les utilisateurs
                </a>
            </div>
        </div>

        <!-- Alertes cas urgents -->
        @php
            $urgentCases = \App\Models\AiAnalysis::whereIn('grade_retinopathie', ['R3', 'R4'])
                ->whereNull('validation_medecin')
                ->count();
        @endphp
        
        @if($urgentCases > 0)
        <div class="mb-8">
            <div class="bg-red-50 border-l-4 border-red-500 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">
                            {{ $urgentCases }} patient(s) nécessitent un suivi urgent
                        </p>
                        <p class="text-sm text-red-700 mt-1">
                            Cas de rétinopathie sévère ou proliférante détectés récemment.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Content Grid: Diagnostics récents + Diagramme circulaire -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Table des diagnostics récents (TOUS visibles avec pagination) -->
            <div class="card p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Diagnostics Récents</h2>
                    <span class="text-sm text-gray-500">Total: {{ $recentAnalyses->total() }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Grade</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentAnalyses as $analysis)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="font-medium text-gray-900">
                                        @if($analysis->consultation && $analysis->consultation->patient)
                                            {{ $analysis->consultation->patient->nom ?? '' }} {{ $analysis->consultation->patient->prenom ?? '' }}
                                        @else
                                            Patient inconnu
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $analysis->grade_retinopathie == 'R0' ? 'bg-green-100 text-green-800' : 
                                           ($analysis->grade_retinopathie == 'R4' ? 'bg-red-100 text-red-800' : 
                                           ($analysis->grade_retinopathie == 'R3' ? 'bg-orange-100 text-orange-800' :
                                           'bg-yellow-100 text-yellow-800')) }}">
                                        {{ $analysis->grade_retinopathie ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                    {{ $analysis->created_at ? $analysis->created_at->format('d/m/Y H:i') : 'N/A' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if($analysis->validation_medecin)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Validé
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            En attente
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                    Aucun diagnostic effectué pour le moment
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($recentAnalyses->hasPages())
                <div class="mt-4">
                    {{ $recentAnalyses->links() }}
                </div>
                @endif
            </div>

            <!-- Diagramme Circulaire - Répartition des diagnostics -->
            <div class="card p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Répartition des diagnostics</h2>
                    <button onclick="exportChartAsImage()" class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/>
                        </svg>
                        Exporter
                    </button>
                </div>
                <div class="relative" style="height: 320px;">
                    <canvas id="diagnosisChart"></canvas>
                </div>
                <div class="mt-4 text-center text-sm text-gray-500">
                    Diagramme mis à jour automatiquement
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    let diagnosisChart = null;

    document.addEventListener('DOMContentLoaded', function() {
        initializeChart();
    });

    function initializeChart() {
        const ctx = document.getElementById('diagnosisChart');
        if (!ctx) return;

        // Données provenant du contrôleur
        const distribution = @json($distribution);
        
        const labels = ['R0 (Normal)', 'R1 (Léger)', 'R2 (Modéré)', 'R3 (Sévère)', 'R4 (Proliférant)'];
        const data = [
            distribution['R0'] || 0,
            distribution['R1'] || 0,
            distribution['R2'] || 0,
            distribution['R3'] || 0,
            distribution['R4'] || 0
        ];
        
        const colors = ['#10b981', '#3b82f6', '#f59e0b', '#f97316', '#ef4444'];

        if (diagnosisChart) {
            diagnosisChart.destroy();
        }

        diagnosisChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 12,
                            usePointStyle: true,
                            font: { size: 11 },
                            boxWidth: 10
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%',
                layout: {
                    padding: 10
                }
            }
        });
    }

    function exportChartAsImage() {
        const canvas = document.getElementById('diagnosisChart');
        if (!canvas) return;
        
        const link = document.createElement('a');
        const date = new Date().toISOString().split('T')[0];
        link.download = `repartition-diagnostics-${date}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    }

    // Rafraîchir le graphique si nécessaire (ex: après ajout de diagnostic)
    window.refreshChart = function() {
        fetch(window.location.href)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const scriptContent = doc.querySelector('script');
                if (scriptContent) {
                    const match = scriptContent.innerHTML.match(/const distribution = ({.*?});/s);
                    if (match) {
                        const newDistribution = eval('(' + match[1] + ')');
                        if (diagnosisChart) {
                            const newData = [
                                newDistribution['R0'] || 0,
                                newDistribution['R1'] || 0,
                                newDistribution['R2'] || 0,
                                newDistribution['R3'] || 0,
                                newDistribution['R4'] || 0
                            ];
                            diagnosisChart.data.datasets[0].data = newData;
                            diagnosisChart.update();
                        }
                    }
                }
            })
            .catch(error => console.error('Erreur lors du rafraîchissement:', error));
    };
</script>
@endpush

@push('styles')
<style>
    .card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    
    .btn-primary {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #1A56DB 0%, #10B981 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26, 86, 219, 0.3);
    }
    
    .btn-secondary {
        display: inline-flex;
        align-items: center;
        background: white;
        color: #1A56DB;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        border: 2px solid #1A56DB;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .btn-secondary:hover {
        background: #1A56DB;
        color: white;
        transform: translateY(-2px);
    }
    
    /* Styles du tableau */
    table {
        width: 100%;
    }
    
    tbody tr {
        transition: background 0.2s;
    }
    
    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 16px;
    }
    
    .pagination a, .pagination span {
        padding: 6px 12px;
        border-radius: 8px;
        text-decoration: none;
        color: #1A56DB;
        background: #f3f4f6;
        transition: all 0.2s;
    }
    
    .pagination a:hover {
        background: #1A56DB;
        color: white;
    }
    
    .pagination .active span {
        background: #1A56DB;
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .btn-primary, .btn-secondary {
            padding: 8px 16px;
            font-size: 12px;
        }
        
        .card {
            border-radius: 12px;
        }
        
        table {
            font-size: 12px;
        }
        
        th, td {
            padding: 8px !important;
        }
    }
    
    @media (max-width: 640px) {
        .grid-cols-1 {
            grid-template-columns: 1fr;
        }
        
        .flex.space-x-4 {
            flex-direction: column;
            gap: 10px;
        }
        
        .btn-primary, .btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
@endsection