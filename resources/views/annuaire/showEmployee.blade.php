@extends('layouts.app')

@push('vite')
@vite(['resources/js/employee.js'])
@endpush

@section('content')
<style>
    .edit-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .edit-card {
        background: white;
        border-radius: 25px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: none;
        transition: all 0.3s ease;
    }
    
    .edit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
    }
    
    .edit-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .edit-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 10px,
            rgba(255, 255, 255, 0.05) 10px,
            rgba(255, 255, 255, 0.05) 20px
        );
        animation: float 20s infinite linear;
    }
    
    @keyframes float {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 5px solid white;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        object-fit: cover;
        position: relative;
        z-index: 2;
        margin: 0 auto 1rem;
        transition: all 0.3s ease;
    }
    
    .profile-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }
    
    .avatar-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 5px solid white;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        margin: 0 auto 1rem;
        position: relative;
        z-index: 2;
        transition: all 0.3s ease;
    }
    
    .avatar-placeholder:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }
    
    .employee-name {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        position: relative;
        z-index: 2;
    }
    
    .edit-mode-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        position: relative;
        z-index: 2;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
    
    .back-btn {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 50px;
        padding: 8px 16px;
        text-decoration: none;
        transition: all 0.3s ease;
        z-index: 3;
        position: relative;
    }
    
    .back-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateX(-5px);
    }
    
    .form-section {
        padding: 2rem;
    }
    
    .field-container {
        background: #f8f9ff;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .field-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .field-container:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.1);
    }
    
    .field-container:hover::before {
        opacity: 1;
    }
    
    .field-container.editing {
        border-left-color: #48bb78;
        background: #f0fff4;
    }
    
    .field-container.editing::before {
        background: linear-gradient(135deg, rgba(72, 187, 120, 0.05) 0%, rgba(56, 161, 105, 0.05) 100%);
        opacity: 1;
    }
    
    .field-label {
        font-weight: 600;
        color: #4a5568;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        position: relative;
        z-index: 1;
    }
    
    .field-label i {
        margin-right: 8px;
        color: #667eea;
        width: 20px;
        text-align: center;
    }
    
    .field-display {
        font-size: 1.1rem;
        font-weight: 500;
        color: #2d3748;
        position: relative;
        z-index: 1;
        display: block;
        min-height: 1.5rem;
    }
    
    .field-edit {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 1rem;
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
    }
    
    .field-edit:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }
    
    .role-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: capitalize;
    }
    
    .role-normal { 
        background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
        color: #4a5568; 
    }
    
    .role-responsable { 
        background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
        color: #c53030; 
    }
    
    .role-directeur { 
        background: linear-gradient(135deg, #fbb6ce 0%, #f687b3 100%);
        color: #97266d; 
    }
    
    .role-rh { 
        background: linear-gradient(135deg, #c6f6d5 0%, #9ae6b4 100%);
        color: #276749; 
    }
    
    .conge-display {
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        z-index: 1;
    }
    
    .conge-bar {
        flex-grow: 1;
        height: 8px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .conge-progress {
        height: 100%;
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        border-radius: 4px;
        transition: all 0.3s ease;
    }
    
    .action-section {
        background: #f7fafc;
        padding: 2rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .action-btn {
        border: none;
        border-radius: 12px;
        padding: 12px 20px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        cursor: pointer;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
    }
    
    .btn-edit:hover {
        color: white;
        box-shadow: 0 8px 25px rgba(72, 187, 120, 0.4);
    }
    
    .btn-save {
        background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
        color: white;
    }
    
    .btn-save:hover {
        color: white;
        box-shadow: 0 8px 25px rgba(66, 153, 225, 0.4);
    }
    
    .btn-cancel {
        background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
        color: white;
    }
    
    .btn-cancel:hover {
        color: white;
        box-shadow: 0 8px 25px rgba(160, 174, 192, 0.4);
    }
    
    .btn-delete {
        background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
        color: white;
    }
    
    .btn-delete:hover {
        color: white;
        box-shadow: 0 8px 25px rgba(245, 101, 101, 0.4);
    }
    
    .btn-password {
        background: linear-gradient(135deg, #9f7aea 0%, #805ad5 100%);
        color: white;
    }
    
    .btn-password:hover {
        color: white;
        box-shadow: 0 8px 25px rgba(159, 122, 234, 0.4);
    }
    
    .modal-content {
        border-radius: 20px;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .modal-header {
        border-radius: 20px 20px 0 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
    }
    
    .form-floating > .form-control, .form-select {
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    
    .form-floating > .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .input-group .form-control {
        border-radius: 12px 0 0 12px;
    }
    
    .input-group-text {
        border-radius: 0 12px 12px 0;
        border: 2px solid #e2e8f0;
        border-left: none;
        background: #f7fafc;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .input-group-text:hover {
        background: #edf2f7;
    }
    
    .edit-indicator {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        opacity: 0;
        transition: all 0.3s ease;
        z-index: 2;
    }
    
    .field-container.editing .edit-indicator {
        opacity: 1;
        animation: pulse 2s infinite;
    }
    
    @media (max-width: 768px) {
        .edit-container {
            padding: 1rem 0;
        }
        
        .form-section, .action-section {
            padding: 1.5rem;
        }
        
        .action-section {
            flex-direction: column;
            align-items: stretch;
        }
        
        .action-buttons {
            justify-content: center;
        }
        
        .employee-name {
            font-size: 1.5rem;
        }
        
        .profile-avatar, .avatar-placeholder {
            width: 100px;
            height: 100px;
        }
    }
</style>

<div class="edit-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="edit-card">
                    <!-- Header Section -->
                    <div class="edit-header">
                        <a href="{{ route('annuaire.depart', $employee->service) }}" class="back-btn">
                            <i class="fa fa-arrow-left me-2"></i>Retour
                        </a>
                        
                        <div class="d-flex justify-content-center mb-3">
                            @if ($employee->profile_picture)
                                <img src='{{ route('profile.image', basename($employee->profile_picture)) }}' 
                                     class="profile-avatar" alt="Photo de profil">
                            @else
                                <div class="avatar-placeholder">
                                    <i class="fa fa-user"></i>
                                </div>
                            @endif
                        </div>
                        
                        <h1 class="employee-name">{{ $employee->nom }} {{ $employee->prénom }}</h1>
                        <div class="edit-mode-badge">
                            <i class="fa fa-edit me-2"></i>Mode Édition
                        </div>
                    </div>
                    
                    <!-- Form Section -->
                    <form action="{{ route('annuaire.employee.update', $employee->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-section">
                            <!-- Nom Prénom -->
                            <div class="field-container" id="nom-prénom-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-user"></i>
                                    Nom & Prénom
                                </div>
                                <div class="field-display">{{ $employee->nom }} {{ $employee->prénom }}</div>
                                <div class="row mt-2 d-none">
                                    <div class="col-md-6 mb-2">
                                        <input type="text" name="nom" value="{{ $employee->nom }}" 
                                               class="field-edit form-control" placeholder="Nom">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="prénom" value="{{ $employee->prénom }}" 
                                               class="field-edit form-control" placeholder="Prénom">
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="field-container" id="email-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-envelope"></i>
                                    Adresse Email
                                </div>
                                <div class="field-display">{{ $employee->email }}</div>
                                <input type="email" name="email" value="{{ $employee->email }}" 
                                       class="field-edit form-control d-none mt-2" placeholder="email@exemple.com">
                            </div>

                            <!-- Matricule -->
                            <div class="field-container" id="matricule-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-id-card"></i>
                                    Matricule
                                </div>
                                <div class="field-display">{{ $employee->matricule }}</div>
                                <input type="text" name="matricule" value="{{ $employee->matricule }}" 
                                       class="field-edit form-control d-none mt-2" placeholder="Matricule">
                            </div>

                            <!-- Fonction -->
                            <div class="field-container" id="fonction-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-briefcase"></i>
                                    Fonction
                                </div>
                                <div class="field-display">{{ $employee->fonction }}</div>
                                <input type="text" name="fonction" value="{{ $employee->fonction }}" 
                                       class="field-edit form-control d-none mt-2" placeholder="Fonction">
                            </div>

                            <!-- Service -->
                            <div class="field-container" id="service-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-building"></i>
                                    Service
                                </div>
                                <div class="field-display">{{ $employee->service }}</div>
                                <select class="form-select field-edit d-none mt-2" name="service" required>
                                    @foreach ($services as $service)
                                        <option value="{{$service}}" @if ($employee->service == $service) selected @endif>
                                            {{ $service }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Type -->
                            <div class="field-container" id="type-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-user-tag"></i>
                                    Type d'employé
                                </div>
                                <div class="field-display">
                                    <span class="role-badge role-{{ $employee->type ?? 'normal' }}">
                                        @if ($employee->type == 'rh') Administrateur
                                        @elseif($employee->type == 'directeur') Directeur
                                        @elseif ($employee->type == 'responsable') Responsable
                                        @else Normal
                                        @endif
                                    </span>
                                </div>
                                <select class="form-select field-edit d-none mt-2" name="type" required>
                                    <option value="ouvrier" @if ($employee->type == 'ouvrier') selected @endif>Normal</option>
                                    <option value="responsable" @if ($employee->type == 'responsable') selected @endif>Responsable</option>
                                    <option value="directeur" @if ($employee->type == 'directeur') selected @endif>Directeur</option>
                                    <option value="rh" @if ($employee->type == 'rh') selected @endif>Administrateur</option>
                                </select>
                            </div>

                            <!-- Solde Congé -->
                            <div class="field-container" id="solde-conge-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-calendar-alt"></i>
                                    Solde Congé
                                </div>
                                <div class="field-display">
                                    <div class="conge-display">
                                        <span class="fw-bold">{{ $employee->solde_conge ?? 0 }} jours</span>
                                        <div class="conge-bar">
                                            <div class="conge-progress" style="width: {{ min(($employee->solde_conge ?? 0) * 100 / 30, 100) }}%"></div>
                                        </div>
                                        <small class="text-muted">/ 30 jours</small>
                                    </div>
                                </div>
                                <input type="number" name="solde_conge" value="{{ $employee->solde_conge }}" 
                                       class="field-edit form-control d-none mt-2" placeholder="Nombre de jours" min="0" max="30">
                            </div>

                            <!-- Responsable Hiérarchique -->
                            <div class="field-container" id="responsable-hierarchique-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-user-tie"></i>
                                    Responsable Hiérarchique
                                </div>
                                <div class="field-display">{{ $employee->responsable_hiarchique ?? 'Non spécifié' }}</div>
                                <div class="row mt-2 d-none">
                                    <div class="col-md-8 mb-2">
                                        <input type="text" id="responsable_hiarchique" 
                                               class="field-edit form-control" 
                                               value="{{ $employee->responsable_hiarchique ?? '' }}"
                                               placeholder="Nom du responsable">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="responsable_hiarchique" id="responsable_hiarchique_matricule"
                                               value="{{ $employee->resp_matricule ?? null }}" readonly
                                               class="field-edit form-control bg-light text-center"
                                               placeholder="Matricule">
                                    </div>
                                </div>
                            </div>

                            <!-- Directeur -->
                            <div class="field-container" id="directeur-container">
                                <div class="edit-indicator"></div>
                                <div class="field-label">
                                    <i class="fa fa-crown"></i>
                                    Directeur
                                </div>
                                <div class="field-display">{{ $employee->directeur ?? 'Non spécifié' }}</div>
                                <div class="row mt-2 d-none">
                                    <div class="col-md-8 mb-2">
                                        <input type="text" class="field-edit form-control" id="directeur" 
                                               value="{{ $employee->directeur ?? '' }}"
                                               placeholder="Nom du directeur">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="directeur" id="directeur_matricule" 
                                               value="{{ $employee->dir_matricule ?? null }}" readonly
                                               class="field-edit form-control bg-light text-center"
                                               placeholder="Matricule">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <script>
                            var responsables = {!! json_encode($responsables) !!};
                            var directeurs = {!! json_encode($directeurs) !!};
                        </script>

                        <!-- Action Section -->
                        <div class="action-section">
                            <div class="action-buttons">
                                <button type="submit" id="save-button" class="action-btn btn-save d-none">
                                    <i class="fa fa-check"></i>
                                    Enregistrer
                                </button>
                                <button type="button" id="cancel-button" class="action-btn btn-cancel d-none">
                                    <i class="fa fa-times"></i>
                                    Annuler
                                </button>
                                <button type="button" id="edit-button" class="action-btn btn-edit">
                                    <i class="fa fa-pencil"></i>
                                    Modifier
                                </button>
                                <button type="button" class="action-btn btn-delete" 
                                        data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                        data-employee-id="{{ $employee->id }}" 
                                        data-employee-name="{{ $employee->nom }} {{ $employee->prénom }}">
                                    <i class="fa fa-trash"></i>
                                    Supprimer
                                </button>
                            </div>
                            <button type="button" class="action-btn btn-password" 
                                    data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                <i class="fa fa-lock"></i>
                                Mot de Passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    Confirmation de Suppression
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fa fa-user-times text-danger fa-3x mb-3"></i>
                <h6>Êtes-vous sûr de vouloir supprimer l'employé</h6>
                <p class="text-primary fw-bold h5" id="employeeNameToDelete"></p>
                <small class="text-muted">Cette action est irréversible.</small>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="fa fa-trash me-2"></i>Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">
                    <i class="fa fa-key me-2"></i>
                    Changer le mot de passe
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="changePasswordForm" action="{{ route('annuaire.employee.changePassword', $employee->id) }}" method="POST" class="needs-validation" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3 input-group">
                        <div class="form-floating flex-grow-1">
                            <input type="password" class="form-control" id="newPassword" name="new_password" 
                                   placeholder="Nouveau mot de passe" required minlength="8">
                            <label for="newPassword">Nouveau mot de passe</label>
                            <div class="invalid-feedback">Le mot de passe est requis (min. 8 caractères).</div>
                        </div>
                        <button class="input-group-text" type="button" id="togglePasswordVisibility">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="password" class="form-control" id="confirmPassword" name="confirm_new_password" 
                               placeholder="Confirmation du mot de passe" required minlength="8">
                        <label for="confirmPassword">Confirmation du mot de passe</label>
                        <div class="invalid-feedback">La confirmation du mot de passe ne correspond pas.</div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa fa-key me-2"></i>Changer le mot de passe
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Mode édition functionality
document.getElementById('edit-button').addEventListener('click', function() {
    // Masquer le bouton modifier et afficher enregistrer/annuler
    this.classList.add('d-none');
    document.getElementById('save-button').classList.remove('d-none');
    document.getElementById('cancel-button').classList.remove('d-none');
    
    // Activer le mode édition pour tous les champs
    const fieldContainers = document.querySelectorAll('.field-container');
    fieldContainers.forEach(container => {
        container.classList.add('editing');
        const display = container.querySelector('.field-display');
        const edit = container.querySelectorAll('.field-edit');
        
        if (display) display.classList.add('d-none');
        edit.forEach(input => input.classList.remove('d-none'));
    });
});

// Annuler les modifications
document.getElementById('cancel-button').addEventListener('click', function() {
    // Remettre les boutons dans l'état initial
    document.getElementById('edit-button').classList.remove('d-none');
    document.getElementById('save-button').classList.add('d-none');
    this.classList.add('d-none');
    
    // Désactiver le mode édition
    const fieldContainers = document.querySelectorAll('.field-container');
    fieldContainers.forEach(container => {
        container.classList.remove('editing');
        const display = container.querySelector('.field-display');
        const edit = container.querySelectorAll('.field-edit');
        
        if (display) display.classList.remove('d-none');
        edit.forEach(input => input.classList.add('d-none'));
    });
});

// Modal de suppression
document.getElementById('deleteModal').addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    const employeeId = button.getAttribute('data-employee-id');
    const employeeName = button.getAttribute('data-employee-name');
    
    document.getElementById('employeeNameToDelete').textContent = employeeName;
    document.getElementById('deleteForm').action = `/annuaire/employee/${employeeId}`;
});

// Toggle password visibility
document.getElementById('togglePasswordVisibility').addEventListener('click', function() {
    const passwordField = document.getElementById('newPassword');
    const icon = this.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});

// Validation du formulaire de changement de mot de passe
document.getElementById('changePasswordForm').addEventListener('submit', function(event) {
    const password = document.getElementById('newPassword').value;
    const confirmation = document.getElementById('confirmPassword').value;
    
    if (password !== confirmation) {
        event.preventDefault();
        document.getElementById('confirmPassword').classList.add('is-invalid');
        return false;
    } else {
        document.getElementById('confirmPassword').classList.remove('is-invalid');
    }
    
    if (password.length < 8) {
        event.preventDefault();
        document.getElementById('newPassword').classList.add('is-invalid');
        return false;
    } else {
        document.getElementById('newPassword').classList.remove('is-invalid');
    }
});

// Animation des champs en cours d'édition
document.addEventListener('DOMContentLoaded', function() {
    const fieldContainers = document.querySelectorAll('.field-container');
    
    fieldContainers.forEach(container => {
        container.addEventListener('mouseenter', function() {
            if (this.classList.contains('editing')) {
                this.style.transform = 'translateY(-3px) scale(1.02)';
            }
        });
        
        container.addEventListener('mouseleave', function() {
            if (this.classList.contains('editing')) {
                this.style.transform = 'translateY(-2px) scale(1)';
            }
        });
    });
});
</script>

@endsection