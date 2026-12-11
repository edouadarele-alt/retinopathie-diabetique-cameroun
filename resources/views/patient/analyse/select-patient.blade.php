@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Nouvelle analyse - Sélectionner un patient</h4>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('diagnostic.select-patient.post') }}" method="POST" id="patientForm">
                        @csrf
                        
                        <!-- Recherche de patient -->
                        <div class="form-group mb-4">
                            <label for="patient_search" class="form-label fw-bold">
                                Rechercher un patient <span class="text-danger">*</span>
                            </label>
                            <div class="search-wrapper position-relative">
                                <i class="fas fa-search position-absolute" style="left: 15px; top: 12px; color: #6c757d;"></i>
                                <input type="text" 
                                       id="patient_search" 
                                       class="form-control ps-5" 
                                       placeholder="Tapez le nom, prénom ou téléphone du patient..."
                                       autocomplete="off">
                            </div>
                            <div id="search_results" class="list-group mt-2" style="display: none; max-height: 300px; overflow-y: auto;"></div>
                        </div>
                        
                        <!-- Patient sélectionné (caché) -->
                        <input type="hidden" name="patient_id" id="selected_patient_id" required>
                        
                        <!-- Informations patient sélectionné -->
                        <div id="selected_patient_info" class="alert alert-info mb-4" style="display: none;">
                            <h5>Patient sélectionné :</h5>
                            <p id="selected_patient_name" class="mb-1"></p>
                            <p id="selected_patient_details" class="mb-0 small"></p>
                        </div>
                        
                        <!-- Sélection de l'oeil -->
                        <div class="form-group mb-4">
                            <label class="form-label fw-bold">Œil à analyser <span class="text-danger">*</span></label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="oeil" id="oeil_od" value="OD" checked>
                                    <label class="form-check-label" for="oeil_od">
                                        <i class="fas fa-eye me-1"></i> Œil droit (OD)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="oeil" id="oeil_og" value="OG">
                                    <label class="form-check-label" for="oeil_og">
                                        <i class="fas fa-eye me-1"></i> Œil gauche (OG)
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Type d'analyse -->
                        <div class="form-group mb-4">
                            <label class="form-label fw-bold">Type d'analyse <span class="text-danger">*</span></label>
                            <select name="type_analyse" class="form-select" required>
                                <option value="standard">Standard - Détection de rétinopathie</option>
                                <option value="approfondie">Approfondie - Analyse complète + recommandations</option>
                            </select>
                        </div>
                        
                        <!-- Boutons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="fas fa-arrow-right me-2"></i>Continuer vers l'analyse
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Patients récents -->
            @if(isset($recentPatients) && $recentPatients->count() > 0)
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Patients récents</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($recentPatients as $patient)
                        <button type="button" 
                                class="list-group-item list-group-item-action recent-patient"
                                data-id="{{ $patient->id }}"
                                data-nom="{{ $patient->nom }}"
                                data-prenom="{{ $patient->prenom }}"
                                data-telephone="{{ $patient->telephone }}">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $patient->nom }} {{ $patient->prenom }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-phone-alt me-1"></i>{{ $patient->telephone ?? 'N/A' }} | 
                                        <i class="fas fa-calendar-alt me-1"></i>{{ $patient->date_naissance?->age }} ans
                                    </small>
                                </div>
                                <i class="fas fa-chevron-right text-primary"></i>
                            </div>
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let searchTimeout;
    
    // Recherche de patients
    $('#patient_search').on('keyup', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val();
        
        if (query.length < 2) {
            $('#search_results').hide();
            return;
        }
        
        searchTimeout = setTimeout(function() {
            $.ajax({
                url: '/patients/search',
                method: 'GET',
                data: { query: query },
                success: function(patients) {
                    if (patients.length > 0) {
                        let html = '';
                        patients.forEach(patient => {
                            html += `
                                <a href="#" class="list-group-item list-group-item-action patient-result" 
                                   data-id="${patient.id}"
                                   data-nom="${patient.nom}"
                                   data-prenom="${patient.prenom}"
                                   data-telephone="${patient.telephone || 'N/A'}">
                                    <strong>${patient.nom} ${patient.prenom}</strong><br>
                                    <small class="text-muted">📞 ${patient.telephone || 'N/A'} | 🎂 ${patient.age || '?'} ans</small>
                                </a>
                            `;
                        });
                        $('#search_results').html(html).show();
                    } else {
                        $('#search_results').html('<div class="list-group-item">Aucun patient trouvé</div>').show();
                    }
                }
            });
        }, 300);
    });
    
    // Sélectionner un patient depuis la recherche
    $(document).on('click', '.patient-result', function(e) {
        e.preventDefault();
        selectPatient($(this));
    });
    
    // Sélectionner un patient depuis la liste des récents
    $('.recent-patient').on('click', function() {
        selectPatient($(this));
    });
    
    function selectPatient(element) {
        const id = element.data('id');
        const nom = element.data('nom');
        const prenom = element.data('prenom');
        const telephone = element.data('telephone');
        
        $('#selected_patient_id').val(id);
        $('#selected_patient_name').text(`${nom} ${prenom}`);
        $('#selected_patient_details').text(`📞 ${telephone || 'N/A'}`);
        $('#selected_patient_info').show();
        $('#search_results').hide();
        $('#patient_search').val(`${nom} ${prenom}`);
        $('#submitBtn').prop('disabled', false);
    }
});
</script>
@endpush