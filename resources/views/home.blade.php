@extends('layouts.app')

@push('vite')
    @vite(['resources/js/profile.js'])
@endpush

@section('content')
<style>
    .profile-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .profile-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: none;
        overflow: hidden;
    }

    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 2rem;
        color: white;
        position: relative;
    }

    .profile-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        text-align: center;
    }

    .options-menu {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
    }

    .options-btn {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
        padding: 8px 12px;
    }

    .options-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
    }

    .profile-avatar-section {
        text-align: center;
        padding: 2rem 0;
    }

    .custom-file-upload {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        background-size: cover;
        background-position: center;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 3rem;
        background-color: #f1f5f9;
        position: relative;
        overflow: hidden;
    }

    .custom-file-upload:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
    }

    .custom-file-upload::after {
        content: 'Changer la photo';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .custom-file-upload:hover::after {
        opacity: 1;
    }

    .profile-name {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-top: 1rem;
        border-bottom: 3px solid #667eea;
        display: inline-block;
        padding-bottom: 0.5rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        padding: 2rem;
    }

    .info-card {
        background: #f8fafc;
        border-radius: 15px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border-color: #667eea;
    }

    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding: 1rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: white;
    }

    .info-icon.matricule { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .info-icon.fonction { background: linear-gradient(135deg, #10b981, #059669); }
    .info-icon.service { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .info-icon.email { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

    .info-content h5 {
        font-size: 0.9rem;
        font-weight: 600;
        color: #64748b;
        margin: 0 0 0.25rem 0;
        text-transform: uppercase;
    }

    .info-content span {
        font-size: 1rem;
        font-weight: 500;
        color: #1f2937;
    }

    .modern-alert {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border: none;
        border-left: 4px solid #f59e0b;
        border-radius: 12px;
        padding: 1rem 1.5rem;
        margin: 1.5rem;
    }

    .modern-form {
        background: white;
        padding: 1rem;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .modern-input {
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.75rem;
        transition: all 0.3s ease;
    }

    .modern-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .modern-btn {
        border-radius: 8px;
        font-weight: 600;
        padding: 0.75rem 1.25rem;
        border: none;
        transition: all 0.3s ease;
    }

    .modern-btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .modern-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .modern-btn-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .modern-btn-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    .modern-modal .modal-content {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }

    .modern-modal .modal-header {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none;
        padding: 1.5rem 2rem;
        color: white;
    }

    @media (max-width: 768px) {
        .profile-container { padding: 1rem 0; }
        .info-grid { 
            grid-template-columns: 1fr;
            padding: 1rem;
        }
        .custom-file-upload {
            width: 100px;
            height: 100px;
        }
    }
    /* Option 1: Modern Dark Theme */
.profile-container {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.profile-header {
    background: linear-gradient(135deg, #0f3460 0%, #16537e 100%);
    padding: 2rem;
    color: white;
    position: relative;
}

/* Option 2: Warm Sunset Theme */
.profile-container {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.profile-header {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
    padding: 2rem;
    color: white;
    position: relative;
}

/* Option 3: Green Nature Theme */
.profile-container {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.profile-header {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    padding: 2rem;
    color: white;
    position: relative;
}

/* Option 4: Professional Blue Theme */
.profile-container {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    min-height: 100vh;
    padding: 2rem 0;
}

.profile-header {
    background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
    padding: 2rem;
    color: white;
    position: relative;
}

/* Option 5: Solid Color - Simple and Clean */
.profile-container {
    background: #f8fafc;
    min-height: 100vh;
    padding: 2rem 0;
}

.profile-header {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    padding: 2rem;
    color: white;
    position: relative;
}
</style>

<section class="profile-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="profile-card">
                    <!-- Header -->
                    <div class="profile-header">
                        <h1 class="profile-title">Mes Informations</h1>
                        
                        <div class="options-menu dropdown">
                            <button class="options-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if ($userInfo->profile_picture)
                                <li>
                                    <form action="{{ route('home.delete.picture') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item">
                                            <i class="fa fa-trash"></i> Supprimer Photo
                                        </button>
                                    </form>
                                </li>
                                @endif
                                <li>
                                    <button id="edit-button" class="dropdown-item">
                                        <i class="fa fa-pencil me-1"></i>Modifier Email
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                        <i class="fa fa-lock"></i> Changer Mot de Passe
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Profile Avatar -->
                    <div class="profile-avatar-section">
                        <form id="profilePictureForm" action="{{ route('profile.updatePicture') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <label class="custom-file-upload {{ $userInfo->profile_picture ? '' : 'fa fa-user' }}" 
                                   for="file" 
                                   style="background-image: url('{{ $userInfo->profile_picture ? route('profile.image', basename($userInfo->profile_picture)) : '' }}');">
                                <input type="file" id="file" name="profile_picture" hidden />
                                @if (!$userInfo->profile_picture)
                                    <small style="position: absolute; bottom: 10px; font-size: 0.6rem;">Cliquez ici</small>
                                @endif
                            </label>
                        </form>
                        <h2 class="profile-name">{{ $userInfo->nom . " " . $userInfo->prénom }}</h2>
                    </div>

                    <!-- Information Grid -->
                    <div class="info-grid">
                        <div class="info-card">
                            <div class="info-item">
                                <div class="info-icon matricule">
                                    <i class="fa fa-id-card"></i>
                                </div>
                                <div class="info-content">
                                    <h5>Matricule</h5>
                                    <span>{{ $userInfo->matricule }}</span>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon fonction">
                                    <i class="fa fa-briefcase"></i>
                                </div>
                                <div class="info-content">
                                    <h5>Fonction</h5>
                                    <span>{{ $userInfo->fonction }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="info-item">
                                <div class="info-icon service">
                                    <i class="fa fa-building"></i>
                                </div>
                                <div class="info-content">
                                    <h5>Service</h5>
                                    <span>{{ $userInfo->service }}</span>
                                </div>
                            </div>

                            <div class="info-item">
                                <div class="info-icon email">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="info-content">
                                    <h5>Email</h5>
                                    @if ($userInfo->email)
                                        <div id="emailSection">
                                            <span id="email-display">{{ $userInfo->email }}</span>
                                        </div>
                                        <div id="email-form-container" class="modern-form d-none mt-2">
                                            <form action="{{ route('home.update') }}" method="POST" class="d-flex">
                                                @csrf
                                                @method('PUT')
                                                <input type="email" value="{{ old('email') }}" name="email" 
                                                       class="form-control modern-input me-2" 
                                                       placeholder="Email (example@email.com)">
                                                <button type="submit" class="btn modern-btn modern-btn-warning me-1">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                                <button type="button" id="cancel-button" class="btn btn-secondary modern-btn">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted">Non renseigné</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!$userInfo->email)
                    <div class="modern-alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-3"></i>
                            <div>
                                <strong>Attention !</strong> Vous devez entrer votre adresse e-mail pour recevoir les notifications.
                            </div>
                        </div>
                        <div class="modern-form mt-3">
                            <form action="{{ route('home.update') }}" method="POST" class="d-flex">
                                @csrf
                                @method('PUT')
                                <input type="email" value="{{ old('email') }}" name="email" 
                                       class="form-control modern-input me-2" 
                                       placeholder="example@email.com">
                                <button type="submit" class="btn modern-btn modern-btn-primary">
                                    <i class="fa fa-check"></i> Enregistrer
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal pour changer le mot de passe -->
<div class="modal modern-modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changePasswordModalLabel">Changer le mot de passe</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="changePasswordForm" action="{{ route('annuaire.employee.changePassword', auth()->user()->id) }}" method="POST" class="needs-validation" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3 input-group">
                        <div class="form-floating flex-grow-1">
                            <input type="password" class="form-control modern-input" id="newPassword" name="new_password" value="{{ old('new_password') }}" placeholder="Nouveau mot de passe" required minlength="8">
                            <label for="newPassword">Nouveau mot de passe</label>
                            <div class="invalid-feedback">Le mot de passe est requis et doit contenir au moins 8 caractères.</div>
                        </div>
                        <button class="input-group-text eye-icon" type="button" id="togglePasswordVisibility">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                    <div class="mb-3 form-floating">
                        <input type="password" class="form-control modern-input" id="confirmPassword" name="confirm_new_password" value="{{ old('confirm_new_password') }}" placeholder="Confirmation du mot de passe" required minlength="8">
                        <label for="confirmPassword">Confirmation du mot de passe</label>
                        <div class="invalid-feedback">La confirmation du mot de passe est incorrecte.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary modern-btn" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn modern-btn modern-btn-success">Changer le mot de passe</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection