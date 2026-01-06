@extends('layouts.app')
@push('vite')
    @vite(['resources/js/department.js'])
@endpush

<!-- Ajout de Select2 CSS et JS -->
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        .department-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #dee2e6;
            height: 100%;
        }

        .department-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .add-department-card {
            border: 2px dashed #28a745;
            transition: all 0.2s;
            height: 100%;
        }

        .add-department-card:hover {
            background-color: #f8f9fa;
            border-color: #20c997;
        }

        .card-footer {
            padding: 0.5rem 1rem;
        }

        .badge {
            font-size: 0.8em;
        }

        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
            padding: 5px;
        }

        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
            background: #e9ecef;
            border: 1px solid #ced4da;
            color: #495057;
        }

        .modal-header {
            padding: 1rem 1.5rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .nav-tabs {
            margin-bottom: 1rem;
            border-bottom: 1px solid #dee2e6;
        }

        .nav-tabs .nav-link {
            color: #495057;
            border: 1px solid transparent;
            border-top-left-radius: 0.25rem;
            border-top-right-radius: 0.25rem;
        }

        .nav-tabs .nav-link.active {
            color: #0d6efd;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
        }

        .nav-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
            isolation: isolate;
        }

        .select2-container--bootstrap-5 .select2-results__option[aria-disabled=true] {
            display: none;
        }

        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
            background: #e9ecef;
            border: 1px solid #ced4da;
            color: #495057;
            margin-top: 0.25rem;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush

@section('content')
<div class="container mt-4">
    <!-- Messages de succès/erreur -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between my-3">
        <h2 class="mb-2">
            <b class="border-bottom border-black border-2 no-break" style="color: black;">
                <em>Gestion des Fichiers par Département</em>
            </b>
        </h2>
        <input type="text" id="departmentFilter" class="form-control mx-1 mb-2" placeholder="Search departments...">
    </div>

    <div class="row departments">
        @foreach ($departments as $department)
            @php
                $assignedUsersCount = \App\Models\DepartmentAssignment::where('department_name', $department)->count();
                $serviceUsersCount = \App\Models\User::where('service', $department)->count();
                $totalUsers = $assignedUsersCount + $serviceUsersCount;
            @endphp
            <div class="col-lg-3 col-md-4 col-sm-6 department-item" data-service="{{ $department }}">
                <div class="card department-card h-100">
                    <a class="nav-link text-decoration-none" href="{{ route('files.department', $department) }}">
                        <div class="card-body text-center">
                            <i class="fas fa-building fa-3x mb-3 text-primary"></i>
                            <h5 class="card-title">{{ __($department) }}</h5>
                            <div class="mt-2">
                             
                            </div>
                        </div>
                    </a>
                   
                </div>
            </div>
        @endforeach
         <div class="col-lg-3 col-md-4 col-sm-6 department-item">
    <a class="nav-link card add-department-card border-0 shadow-sm hover-lift h-100 text-decoration-none" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
        <div class="card-body text-center d-flex flex-column justify-content-center p-4">
            <!-- Conteneur avec effet de fond dégradé -->
            <div class="icon-container mb-3 mx-auto">
                <div class="gradient-circle-create">
                    <i class="fas fa-plus fa-2x text-white"></i>
                </div>
            </div>
            
            <h5 class="card-title fw-bold text-dark mb-2">{{ __('Créer un Département') }}</h5>
            <p class="card-text text-muted small mb-0">{{ __('Ajouter un nouveau département') }}</p>
            
            <!-- Indicateur d'action -->
            <div class="action-indicator mt-3">
                <span class="badge bg-primary-soft text-primary">{{ __('Nouveau') }}</span>
            </div>
        </div>
    </a>
</div>

<style>
.add-department-card {
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
    background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
    cursor: pointer;
}

.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.icon-container {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gradient-circle-create {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #007bff 0%, #6610f2 50%, #e83e8c 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

/* Effet de brillance qui traverse le cercle */
.gradient-circle-create::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
    transform: rotate(-45deg);
    transition: all 0.6s ease;
    opacity: 0;
}

.add-department-card:hover .gradient-circle-create {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
}

.add-department-card:hover .gradient-circle-create::before {
    opacity: 1;
    animation: shine 0.6s ease-in-out;
}

.action-indicator {
    opacity: 0;
    transition: all 0.3s ease;
}

.add-department-card:hover .action-indicator {
    opacity: 1;
    transform: translateY(-5px);
}

.card-title {
    font-size: 1.1rem;
    color: #2c3e50;
    transition: color 0.3s ease;
}

.add-department-card:hover .card-title {
    color: #007bff;
}

.card-text {
    font-size: 0.85rem;
    line-height: 1.4;
}

/* Badge personnalisé */
.bg-primary-soft {
    background-color: rgba(0, 123, 255, 0.1) !important;
    border: 1px solid rgba(0, 123, 255, 0.2);
}

.text-primary {
    color: #007bff !important;
}

/* Animation de brillance */
@keyframes shine {
    0% { 
        transform: translateX(-100%) translateY(-100%) rotate(-45deg);
    }
    100% { 
        transform: translateX(100%) translateY(100%) rotate(-45deg);
    }
}

/* Animation de pulsation pour l'icône plus */
@keyframes plusPulse {
    0% { transform: scale(1) rotate(0deg); }
    50% { transform: scale(1.1) rotate(90deg); }
    100% { transform: scale(1) rotate(180deg); }
}

.add-department-card:hover .gradient-circle-create i {
    animation: plusPulse 1s ease-in-out infinite;
}

/* Effet de bordure animée */
.add-department-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 12px;
    padding: 2px;
    background: linear-gradient(45deg, #007bff, #6610f2, #e83e8c, #007bff);
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask-composite: exclude;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.add-department-card:hover::before {
    opacity: 1;
    animation: borderRotate 2s linear infinite;
}

@keyframes borderRotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
   {{-- new depart --}}
<div class="modal fade" id="createDepartmentModal" tabindex="-1" aria-labelledby="createDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header avec design moderne -->
            <div class="modal-header border-0 position-relative overflow-hidden">
                <div class="gradient-bg"></div>
                <div class="d-flex align-items-center position-relative">
                    <div class="icon-wrapper me-3">
                        <i class="fas fa-building-user text-white"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white mb-1 fw-bold" id="createDepartmentModalLabel">
                            {{ __('Créer un Nouveau Département') }}
                        </h5>
                        <p class="text-white-50 mb-0 small">{{ __('Ajouter un département à votre organisation') }}</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white position-relative" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body avec design amélioré -->
            <div class="modal-body p-4">
                <form id="createDepartmentForm" action="{{ route('annuaire.depart.store') }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    
                    <!-- Indicateur de progression -->
                    <div class="progress-indicator mb-4">
                        <div class="step active">
                            <div class="step-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <span class="step-label">{{ __('Informations') }}</span>
                        </div>
                    </div>

                    <!-- Champ avec design moderne -->
                    <div class="form-group-modern mb-4">
                        <div class="input-wrapper">
                            <label for="nomService" class="form-label-modern">
                                <i class="fas fa-building me-2 text-primary"></i>
                                {{ __('Nom du Département') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control form-control-modern" 
                                   id="nomService" 
                                   name="nomService" 
                                   placeholder="{{ __('Entrez le nom du département...') }}"
                                   required>
                            <div class="input-border"></div>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                {{ __('Le nom du département est requis.') }}
                            </div>
                            <div class="valid-feedback">
                                <i class="fas fa-check-circle me-1"></i>
                                {{ __('Parfait !') }}
                            </div>
                        </div>
                        
                        <!-- Compteur de caractères -->
                        <div class="char-counter mt-2">
                            <small class="text-muted">
                                <span id="charCount">0</span>/50 {{ __('caractères') }}
                            </small>
                        </div>
                    </div>

                    <!-- Suggestions -->
                    <div class="suggestions-box mb-4">
                        <div class="suggestions-header">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            <span class="small fw-medium">{{ __('Suggestions') }}</span>
                        </div>
                        <div class="suggestions-content">
                            <div class="suggestion-tags">
                                <span class="suggestion-tag" data-suggestion="Ressources Humaines">{{ __('RH') }}</span>
                                <span class="suggestion-tag" data-suggestion="Marketing">{{ __('Marketing') }}</span>
                                <span class="suggestion-tag" data-suggestion="Informatique">{{ __('IT') }}</span>
                                <span class="suggestion-tag" data-suggestion="Commercial">{{ __('Commercial') }}</span>
                                <span class="suggestion-tag" data-suggestion="Finance">{{ __('Finance') }}</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer avec buttons redessinés -->
            <div class="modal-footer border-0 p-4 pt-0">
                <div class="d-flex gap-3 w-100">
                    <button type="button" class="btn btn-cancel flex-fill" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>
                        {{ __('Annuler') }}
                    </button>
                    <button type="submit" form="createDepartmentForm" class="btn btn-create flex-fill">
                        <i class="fas fa-plus me-2"></i>
                        {{ __('Créer le Département') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Modal général */
.modal-content {
    border-radius: 16px;
    overflow: hidden;
}

/* Header avec gradient */
.modal-header {
    padding: 1.5rem;
    position: relative;
}

.gradient-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #007bff 0%, #6610f2 50%, #e83e8c 100%);
    opacity: 1;
}

.icon-wrapper {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
}

.icon-wrapper i {
    font-size: 1.5rem;
}

/* Indicateur de progression */
.progress-indicator {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    opacity: 0.5;
    transition: all 0.3s ease;
}

.step.active {
    opacity: 1;
}

.step-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #007bff, #6610f2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.step-label {
    font-size: 0.8rem;
    font-weight: 500;
    color: #6c757d;
}

/* Formulaire moderne */
.form-group-modern {
    position: relative;
}

.form-label-modern {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    font-size: 0.95rem;
}

.input-wrapper {
    position: relative;
}

.form-control-modern {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 12px 16px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.form-control-modern:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    background: white;
}

.input-border {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 2px;
    background: linear-gradient(135deg, #007bff, #6610f2);
    width: 0;
    transition: width 0.3s ease;
}

.form-control-modern:focus + .input-border {
    width: 100%;
}

/* Compteur de caractères */
.char-counter {
    text-align: right;
}

/* Suggestions */
.suggestions-box {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 16px;
    border: 1px solid #e9ecef;
}

.suggestions-header {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
    color: #6c757d;
}

.suggestion-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.suggestion-tag {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 20px;
    padding: 6px 12px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #6c757d;
}

.suggestion-tag:hover {
    background: #007bff;
    color: white;
    border-color: #007bff;
    transform: translateY(-1px);
}

/* Buttons modernes */
.btn-cancel {
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    color: #6c757d;
    border-radius: 12px;
    padding: 12px 24px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-cancel:hover {
    background: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
    transform: translateY(-1px);
}

.btn-create {
    background: linear-gradient(135deg, #28a745, #20c997);
    border: none;
    color: white;
    border-radius: 12px;
    padding: 12px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.btn-create:hover {
    background: linear-gradient(135deg, #218838, #1cc88a);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    color: white;
}

/* Feedback messages */
.invalid-feedback {
    display: block;
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 8px;
}

.valid-feedback {
    display: block;
    color: #28a745;
    font-size: 0.875rem;
    margin-top: 8px;
}

/* Animations d'entrée */
.modal.fade .modal-dialog {
    transform: scale(0.8) translateY(-50px);
    transition: all 0.3s ease;
}

.modal.show .modal-dialog {
    transform: scale(1) translateY(0);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('nomService');
    const charCount = document.getElementById('charCount');
    const suggestions = document.querySelectorAll('.suggestion-tag');
    
    // Compteur de caractères
    if (input && charCount) {
        input.addEventListener('input', function() {
            charCount.textContent = this.value.length;
            
            // Validation en temps réel
            if (this.value.length > 0) {
                this.classList.add('is-valid');
                this.classList.remove('is-invalid');
            }
        });
    }
    
    // Gestion des suggestions
    suggestions.forEach(tag => {
        tag.addEventListener('click', function() {
            if (input) {
                input.value = this.dataset.suggestion;
                input.focus();
                charCount.textContent = input.value.length;
                input.classList.add('is-valid');
                input.classList.remove('is-invalid');
            }
        });
    });
    
    // Validation Bootstrap
    const form = document.getElementById('createDepartmentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    }
});
</script>
       @if(auth()->user()->isRh())
<div class="col-lg-3 col-md-4 col-sm-6 department-item">
    <div class="card add-department-card h-100 border-0 shadow-sm hover-lift">
        <a class="nav-link text-decoration-none" data-bs-toggle="modal" data-bs-target="#assignDepartmentModal">
            <div class="card-body text-center d-flex flex-column justify-content-center p-4">
                <!-- Conteneur avec effet de fond dégradé -->
                <div class="icon-container mb-3 mx-auto">
                    <div class="gradient-circle">
                        <i class="fas fa-users-gear fa-2x text-white"></i>
                    </div>
                </div>
                
                <h5 class="card-title fw-bold text-dark mb-2">{{ __('Gérer Départements') }}</h5>
                <p class="card-text text-muted small mb-0">{{ __('Administrer les départements et équipes') }}</p>
                
                <!-- Indicateur d'action -->
                <div class="action-indicator mt-3">
                    <i class="fas fa-arrow-right text-success"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<style>
.add-department-card {
    transition: all 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
    background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
}

.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.icon-container {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gradient-circle {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #28a745 0%, #20c997 50%, #17a2b8 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    transition: all 0.3s ease;
}

.add-department-card:hover .gradient-circle {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}

.action-indicator {
    opacity: 0;
    transition: all 0.3s ease;
}

.add-department-card:hover .action-indicator {
    opacity: 1;
    transform: translateX(5px);
}

.card-title {
    font-size: 1.1rem;
    color: #2c3e50;
}

.card-text {
    font-size: 0.85rem;
    line-height: 1.4;
}

/* Animation au survol pour le lien */
.add-department-card a:hover {
    text-decoration: none !important;
}

/* Effet de pulsation sur l'icône */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.add-department-card:hover .gradient-circle i {
    animation: pulse 1.5s infinite;
}
</style>
@endif
    </div>
</div>

<!-- Modal pour gérer les départements -->
<div class="modal fade" id="assignDepartmentModal" tabindex="-1" aria-labelledby="assignDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="assignDepartmentModalLabel">
                    <i class="fas fa-building me-2"></i>Gestion des Départements
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Onglets -->
            <ul class="nav nav-tabs" id="departmentTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="assign-tab" data-bs-toggle="tab" data-bs-target="#assign-tab-pane" type="button" role="tab" aria-controls="assign-tab-pane" aria-selected="true">
                        <i class="fas fa-user-plus me-2"></i>Affecter Département
                    </button>
                </li>
               
            </ul>
            
            <div class="tab-content" id="departmentTabsContent">
                <!-- Onglet Affectation -->
                <div class="tab-pane fade show active" id="assign-tab-pane" role="tabpanel" aria-labelledby="assign-tab" tabindex="0">
                    <form id="assignDepartmentForm" method="POST" action="{{ route('file.depart.assign') }}">
                        @csrf
                        <div class="modal-body">
                            <!-- Sélection du département -->
                            <div class="mb-4">
                                <label for="selectedDepartment" class="form-label fw-bold">
                                    <i class="fas fa-building me-2"></i>Département à affecter
                                </label>
                                <select class="form-select select2-department" id="selectedDepartment" name="department_id" required>
                                    <option value="">-- Sélectionner un département --</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department }}">{{ $department }}</option>
                                    @endforeach
                                      <button class="nav-link" id="create-tab" data-bs-toggle="tab" data-bs-target="#create-tab-pane" type="button" role="tab" aria-controls="create-tab-pane" aria-selected="false">
                        <i class="fas fa-plus-circle me-2"></i>Créer Département
                    </button>
                                    <option value="new_department" class="text-primary fw-bold" style="background-color: #e3f2fd;">
                                        ➕ Créer un nouveau département
                                    </option>
                                </select>
                            </div>

                            <!-- Section pour créer un nouveau département (cachée par défaut) -->
                            <div id="newDepartmentSection" class="mb-4 d-none">
                                <div class="card border-primary">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0 text-primary">
                                            <i class="fas fa-plus-circle me-2"></i>Nouveau Département
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="quickNewDepartmentName" class="form-label">Nom du département</label>
                                                <input type="text" class="form-control" id="quickNewDepartmentName" name="new_department_name" placeholder="Entrez le nom du département">
                                                <div class="form-text">Ce nom sera utilisé pour créer le nouveau département</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Type d'affectation -->
                           
                                         <label class="form-label fw-bold">
                                        <i class="fas fa-users me-2"></i>Type d'affectation
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-check form-check-card">
                                                <input class="form-check-input" type="radio" name="assignment_type" id="assignToServices" value="services" checked>
                                                <label class="form-check-label card h-100" for="assignToServices">
                                                    <div class="card-body text-center">
                                                        <i class="fas fa-sitemap fa-2x mb-2 text-primary"></i>
                                                        <h6>Services Complets</h6>
                                                        <small class="text-muted">Affecter tous les utilisateurs d'un ou plusieurs services</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check form-check-card">
                                                <input class="form-check-input" type="radio" name="assignment_type" id="assignToUsers" value="users">
                                                <label class="form-check-label card h-100" for="assignToUsers">
                                                    <div class="card-body text-center">
                                                        <i class="fas fa-user-friends fa-2x mb-2 text-success"></i>
                                                        <h6>Utilisateurs Spécifiques</h6>
                                                        <small class="text-muted">Sélectionner des utilisateurs individuellement</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section Services -->
                                <div id="servicesSection" class="mb-4">
                                    <label for="selectedServices" class="form-label fw-bold">
                                        <i class="fas fa-sitemap me-2"></i>Sélectionner les services
                                    </label>
                                    <select class="form-select select2-services" id="selectedServices" name="services[]" multiple="multiple">
                                        @foreach($allServices ?? [] as $service)
                                            <option value="{{ $service->nomService }}">
                                                {{ $service->nomService }} 
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>Tous les utilisateurs des services sélectionnés seront affectés au département
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>Un nouveau département sera créé pour chaque service sélectionné avec le format: [Département]-[Service]
                                    </div>
                                </div>

                                <!-- Section Utilisateurs -->
                                <div id="usersSection" class="mb-4 ">
                                    <label for="selectedUsers" class="form-label fw-bold">
                                        <i class="fas fa-user-friends me-2"></i>Sélectionner les utilisateurs
                                    </label>
                                    <select class="form-select select2-users" id="selectedUsers" name="users[]" multiple="multiple">
                                        @foreach($allUsers ?? [] as $user)
                                            <option value="{{ $user->id }}" data-service="{{ $user->service }}">
                                                {{ $user->nom }} {{ $user->prénom }} 
                                                <small>({{ $user->matricule }} - {{ $user->service }})</small>
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>Sélectionnez individuellement les utilisateurs à affecter
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>Un nouveau département sera créé pour chaque utilisateur sélectionné avec le format: [Département]-[Nom_Utilisateur]
                                    </div>
                                </div>
                            </div> <div class="mb-4">
                          
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Annuler
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-user-plus me-2"></i>Affecter au Département
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<style>
.form-check-card .form-check-input {
    position: absolute;
    top: 10px;
    right: 10px;
}

.form-check-card .card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid #e9ecef;
}

.form-check-card .card:hover {
    border-color: #007bff;
    box-shadow: 0 4px 8px rgba(0,123,255,0.1);
}

.form-check-card input:checked + .card {
    border-color: #007bff;
    background-color: #f8f9fa;
}

.select2-container {
    width: 100% !important;
}

#newDepartmentSection .card {
    border-left: 4px solid #007bff;
}

.user-preview-item {
    display: inline-block;
    margin: 2px;
    padding: 4px 8px;
    background-color: #e3f2fd;
    border-radius: 12px;
    font-size: 0.85em;
}

.nav-tabs .nav-link {
    border-bottom: 2px solid transparent;
}

.nav-tabs .nav-link.active {
    background-color: #f8f9fa;
    border-bottom-color: #007bff;
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialisation des Select2
    $('.select2-department').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionner un département',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#assignDepartmentModal')
    });

    $('.select2-services').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionner des services',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#assignDepartmentModal')
    });

    $('.select2-users').select2({
        theme: 'bootstrap-5',
        placeholder: 'Sélectionner des utilisateurs',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#assignDepartmentModal')
    });

    // Gestion du changement de département
    $('#selectedDepartment').on('change', function() {
        const selectedValue = $(this).val();
        const newDepartmentSection = $('#newDepartmentSection');
        
        if (selectedValue === 'new_department') {
            newDepartmentSection.removeClass('d-none');
            $('#quickNewDepartmentName').prop('required', true);
        } else {
            newDepartmentSection.addClass('d-none');
            $('#quickNewDepartmentName').prop('required', false);
            $('#quickNewDepartmentName').val(''); // Vide le champ
        }
        
        updateUserOptionsBasedOnDepartment(selectedValue);
    });

    // Gestion du changement de type d'affectation
    $('input[name="assignment_type"]').on('change', function() {
        const assignmentType = $(this).val();
        
        if (assignmentType === 'services') {
            $('#servicesSection').removeClass('d-none');
            $('#usersSection').addClass('d-none');
        } else {
            $('#servicesSection').addClass('d-none');
            $('#usersSection').removeClass('d-none');
        }
    });

    // Validation du formulaire
    $('#assignDepartmentForm').on('submit', function(e) {
        const department = $('#selectedDepartment').val();
        const assignmentType = $('input[name="assignment_type"]:checked').val();
        
        if (department === 'new_department' && !$('#quickNewDepartmentName').val().trim()) {
            e.preventDefault();
            alert('Veuillez entrer un nom pour le nouveau département');
            $('#quickNewDepartmentName').focus();
            return false;
        }
        
        if (assignmentType === 'users' && $('#selectedUsers').val().length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un utilisateur');
            return false;
        }
        
        if (assignmentType === 'services' && $('#selectedServices').val().length === 0) {
            e.preventDefault();
            alert('Veuillez sélectionner au moins un service');
            return false;
        }
    });
});
</script>
@endpush
