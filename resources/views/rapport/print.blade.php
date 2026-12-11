<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport Médical - {{ $patient->nom }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #1a202c;
            font-size: 13px;
            line-height: 1.5;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #1a56db;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .header h1 {
            color: #1a56db;
            margin: 0;
        }
        
        .patient-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        .patient-info h2 {
            margin: 0 0 8px 0;
        }
        
        .patient-info .info-line {
            display: inline-block;
            margin-right: 20px;
        }
        
        /* Tableau pour les cartes */
        .grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .grid-table td {
            width: 50%;
            padding: 0 10px;
            vertical-align: top;
        }
        
        .grid-table td:first-child {
            padding-left: 0;
        }
        
        .grid-table td:last-child {
            padding-right: 0;
        }
        
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            min-height: 380px;
            background: white;
        }
        
        .card h3 {
            color: #1a56db;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        
        .grade {
            font-size: 24px;
            font-weight: 800;
            padding: 5px 0;
        }
        
        .grade-r0 { color: #10b981; }
        .grade-r1 { color: #f59e0b; }
        .grade-r2 { color: #f97316; }
        .grade-r3 { color: #ef4444; }
        .grade-r4 { color: #7f1d1d; }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
        }
        
        .signature {
            margin-top: 20px;
            text-align: center;
        }
        
        .signature-line {
            width: 150px;
            border-top: 2px solid #1a202c;
            margin: 8px auto;
        }
        
        ul {
            padding-left: 20px;
            margin-top: 5px;
        }
        
        ul li {
            margin-bottom: 4px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 11px;
            margin: 2px 2px 2px 0;
        }
        
        .badge-present {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .badge-absent {
            background: #d1fae5;
            color: #065f46;
        }
        
        .prob-bar {
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            margin: 3px 0 8px 0;
        }
        
        .prob-fill {
            height: 100%;
            border-radius: 3px;
        }
        
        .info-row {
            padding: 4px 0;
            border-bottom: 1px dashed #f1f5f9;
        }
        
        .info-row .label {
            display: inline-block;
        }
        
        .info-row .value {
            float: right;
            font-weight: bold;
        }
        
        .clearfix {
            clear: both;
        }
        
        .section-synthese {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            background: #f8fafc;
        }
        
        .section-synthese h3 {
            color: #1a56db;
            margin: 0 0 10px 0;
        }
        
        .urgence-text {
            color: #ef4444;
            font-weight: 700;
        }
        
        .separator {
            border: 0;
            height: 1px;
            background: #e2e8f0;
            margin: 20px 0;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-10 {
            margin-top: 10px;
        }
        
        .mt-20 {
            margin-top: 20px;
        }
        
        /* Tableau pour les probabilités */
        .prob-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .prob-table td {
            padding: 2px 0;
        }
        
        .prob-table .label-cell {
            width: 80px;
        }
        
        .prob-table .value-cell {
            width: 50px;
            text-align: right;
            font-weight: bold;
        }
        
        .prob-table .bar-cell {
            padding-left: 5px;
        }
        
        /* Tableau pour les badges */
        .badge-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .badge-table td {
            padding: 2px 4px 2px 0;
        }
        
        @media print {
            body { margin: 10px; }
            .card { min-height: auto; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rapport Medical</h1>
        <p style="color: #64748b;">Systeme de Diagnostic Assiste par IA</p>
        <p>N° Rapport: #{{ str_pad($rapport->id, 6, '0', STR_PAD_LEFT) }} | Date: {{ $rapport->created_at ? $rapport->created_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="patient-info">
        <h2>{{ $patient->prenom }} {{ $patient->nom }}</h2>
        <div>
            <span class="info-line"><strong>Code:</strong> {{ $patient->code_patient ?? 'N/A' }}</span>
            <span class="info-line"><strong>Age:</strong> {{ isset($patient->date_naissance) ? \Carbon\Carbon::parse($patient->date_naissance)->age : '?' }} ans</span>
            <span class="info-line"><strong>Diabete:</strong> {{ $patient->type_diabete ?? 'Non specifie' }}</span>
            <span class="info-line"><strong>Region:</strong> {{ $patient->region ?? 'N/A' }}</span>
        </div>
    </div>

    <!-- Utilisation d'un tableau pour les 2 colonnes -->
    <table class="grid-table">
        <tr>
            <td>
                <!-- Oeil Droit -->
                <div class="card">
                    <h3>Oeil Droit</h3>
                    @if($analysisRight)
                        <div class="grade grade-{{ strtolower($analysisRight->grade_retinopathie) }}">
                            Grade {{ $analysisRight->grade_retinopathie }}
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Confiance:</span>
                            <span class="value">{{ $analysisRight->score_confiance }}%</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Valide:</span>
                            <span class="value">{{ $analysisRight->validation_medecin ? 'Oui' : 'En attente' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Date:</span>
                            <span class="value">{{ $analysisRight->created_at ? $analysisRight->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                        </div>
                        
                        <div style="margin-top: 10px;">
                            <p style="margin: 0 0 5px 0; font-weight: 600;">Probabilites:</p>
                            <table class="prob-table">
                                <tr>
                                    <td class="label-cell">Normal:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisRight->probabilite_normale * 100) }}%; background: #10b981;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisRight->probabilite_normale * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Leger:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisRight->probabilite_legere * 100) }}%; background: #f59e0b;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisRight->probabilite_legere * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Modere:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisRight->probabilite_moderee * 100) }}%; background: #f97316;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisRight->probabilite_moderee * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Severe:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisRight->probabilite_severe * 100) }}%; background: #ef4444;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisRight->probabilite_severe * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Proliferant:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisRight->probabilite_proliferante * 100) }}%; background: #7f1d1d;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisRight->probabilite_proliferante * 100) }}%</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div style="margin-top: 10px;">
                            <p style="margin: 0 0 5px 0; font-weight: 600;">Lesions:</p>
                            <table class="badge-table">
                                <tr>
                                    <td><span class="badge {{ $analysisRight->presence_microanevrismes ? 'badge-present' : 'badge-absent' }}">Microanevrismes</span></td>
                                    <td><span class="badge {{ $analysisRight->presence_hemorragies ? 'badge-present' : 'badge-absent' }}">Hemorragies</span></td>
                                </tr>
                                <tr>
                                    <td><span class="badge {{ $analysisRight->presence_exsudats ? 'badge-present' : 'badge-absent' }}">Exsudats</span></td>
                                    <td><span class="badge {{ $analysisRight->presence_neovascularisation ? 'badge-present' : 'badge-absent' }}">Neovascularisation</span></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><span class="badge {{ $analysisRight->presence_macular_edema ? 'badge-present' : 'badge-absent' }}">Oedeme maculaire</span></td>
                                </tr>
                            </table>
                        </div>
                        
                        @if($analysisRight->commentaire_medecin)
                            <div style="margin-top: 10px; padding: 10px; background: #f1f5f9; border-radius: 6px;">
                                <strong>Commentaire:</strong> {{ $analysisRight->commentaire_medecin }}
                            </div>
                        @endif
                    @else
                        <p style="color: #94a3b8;">Aucune analyse disponible</p>
                    @endif
                </div>
            </td>
            <td>
                <!-- Oeil Gauche -->
                <div class="card">
                    <h3>Oeil Gauche</h3>
                    @if($analysisLeft)
                        <div class="grade grade-{{ strtolower($analysisLeft->grade_retinopathie) }}">
                            Grade {{ $analysisLeft->grade_retinopathie }}
                        </div>
                        
                        <div class="info-row">
                            <span class="label">Confiance:</span>
                            <span class="value">{{ $analysisLeft->score_confiance }}%</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Valide:</span>
                            <span class="value">{{ $analysisLeft->validation_medecin ? 'Oui' : 'En attente' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Date:</span>
                            <span class="value">{{ $analysisLeft->created_at ? $analysisLeft->created_at->format('d/m/Y H:i') : 'N/A' }}</span>
                        </div>
                        
                        <div style="margin-top: 10px;">
                            <p style="margin: 0 0 5px 0; font-weight: 600;">Probabilites:</p>
                            <table class="prob-table">
                                <tr>
                                    <td class="label-cell">Normal:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisLeft->probabilite_normale * 100) }}%; background: #10b981;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisLeft->probabilite_normale * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Leger:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisLeft->probabilite_legere * 100) }}%; background: #f59e0b;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisLeft->probabilite_legere * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Modere:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisLeft->probabilite_moderee * 100) }}%; background: #f97316;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisLeft->probabilite_moderee * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Severe:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisLeft->probabilite_severe * 100) }}%; background: #ef4444;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisLeft->probabilite_severe * 100) }}%</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">Proliferant:</td>
                                    <td class="bar-cell">
                                        <div class="prob-bar"><div class="prob-fill" style="width: {{ round($analysisLeft->probabilite_proliferante * 100) }}%; background: #7f1d1d;"></div></div>
                                    </td>
                                    <td class="value-cell">{{ round($analysisLeft->probabilite_proliferante * 100) }}%</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div style="margin-top: 10px;">
                            <p style="margin: 0 0 5px 0; font-weight: 600;">Lesions:</p>
                            <table class="badge-table">
                                <tr>
                                    <td><span class="badge {{ $analysisLeft->presence_microanevrismes ? 'badge-present' : 'badge-absent' }}">Microanevrismes</span></td>
                                    <td><span class="badge {{ $analysisLeft->presence_hemorragies ? 'badge-present' : 'badge-absent' }}">Hemorragies</span></td>
                                </tr>
                                <tr>
                                    <td><span class="badge {{ $analysisLeft->presence_exsudats ? 'badge-present' : 'badge-absent' }}">Exsudats</span></td>
                                    <td><span class="badge {{ $analysisLeft->presence_neovascularisation ? 'badge-present' : 'badge-absent' }}">Neovascularisation</span></td>
                                </tr>
                                <tr>
                                    <td colspan="2"><span class="badge {{ $analysisLeft->presence_macular_edema ? 'badge-present' : 'badge-absent' }}">Oedeme maculaire</span></td>
                                </tr>
                            </table>
                        </div>
                        
                        @if($analysisLeft->commentaire_medecin)
                            <div style="margin-top: 10px; padding: 10px; background: #f1f5f9; border-radius: 6px;">
                                <strong>Commentaire:</strong> {{ $analysisLeft->commentaire_medecin }}
                            </div>
                        @endif
                    @else
                        <p style="color: #94a3b8;">Aucune analyse disponible</p>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- Synthese -->
    <div class="section-synthese">
        <h3>Synthese et Recommandations</h3>
        <p><strong>Diagnostic:</strong> {{ $recommendations['status'] ?? 'N/A' }} (Grade {{ $maxGrade ?? '?' }})</p>
        <p><strong>Prochain controle:</strong> {{ $recommendations['delaire'] ?? 'Non specifie' }}</p>
        @if(isset($recommendations['urgence']) && $recommendations['urgence'])
            <p class="urgence-text">URGENT - Consultation immediate recommandee</p>
        @endif
        <p style="margin-top: 10px;">{{ $recommendations['message'] ?? '' }}</p>
        @if(isset($recommendations['actions']) && is_array($recommendations['actions']))
            <div style="margin-top: 10px;">
                <p style="font-weight: 600;">Actions recommandees:</p>
                <ul>
                    @foreach($recommendations['actions'] as $action)
                        <li>{{ $action }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="signature">
            <p>Dr. {{ $rapport->medecin->name ?? 'Medecin traitant' }}</p>
            <div class="signature-line"></div>
            <p style="font-size: 11px; color: #94a3b8;">Signature</p>
        </div>
    </div>
</body>
</html>