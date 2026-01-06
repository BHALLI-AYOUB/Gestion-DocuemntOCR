@extends('layouts.app')

@push('vite')
    @vite(['resources/js/showDepart.js'])
@endpush

@section('content')
<style>
    .employee-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    .employee-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .profile-avatar {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .avatar-placeholder {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        border: 3px solid #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
    }
    
    .stats-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #667eea;
    }
    
    .action-btn {
        border: none;
        border-radius: 8px;
        padding: 8px 12px;
        margin: 0 2px;
        transition: all 0.2s ease;
        font-size: 14px;
    }
    
    .action-btn:hover {
        transform: translateY(-1px);
    }
    
    .btn-view {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }
    
    .btn-delete {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }
    
    .search-box {
        background: white;
        border-radius: 50px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border: none;
        padding: 12px 20px;
        width: 300px;
    }
    
    .filter-tabs {
        background: white;
        border-radius: 15px;
        padding: 0.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        margin-bottom: 1.5rem;
    }
    
    .filter-tab {
        border: none;
        background: transparent;
        padding: 8px 16px;
        border-radius: 10px;
        transition: all 0.2s ease;
        font-weight: 500;
    }
    
    .filter-tab.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .create-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50px;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 15px 0 rgba(102, 126, 234, 0.4);
        transition: all 0.3s ease;
    }
    
    .create-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px 0 rgba(102, 126, 234, 0.6);
        color: white;
    }
    
    .back-btn {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 50px;
        padding: 8px 16px;
        transition: all 0.2s ease;
    }
    
    .back-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
    }
    
    .employee-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }
    
    .employee-info h6 {
        color: #2d3748;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    
    .employee-info p {
        color: #718096;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .badge-role {
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 500;
    }
    
    .role-normal { background: #e2e8f0; color: #4a5568; }
    .role-responsable { background: #fed7d7; color: #c53030; }
    .role-directeur { background: #fbb6ce; color: #97266d; }
    .role-rh { background: #c6f6d5; color: #276749; }
    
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
    
    .form-floating > .form-control {
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    
    .form-floating > .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .no-employees {
        text-align: center;
        padding: 3rem 1rem;
        color: #718096;
    }
    
    .no-employees i {
        font-size: 4rem;
        color: #cbd5e0;
        margin-bottom: 1rem;
    }
    
    @media (max-width: 768px) {
        .employee-grid {
            grid-template-columns: 1fr;
        }
        
        .search-box {
            width: 100%;
        }
        
        .page-header {
            padding: 1.5rem;
        }
    }
</style>

<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <a href="{{ route('annuaire.index') }}" class="back-btn text-decoration-none me-3">
                    <i class="fa fa-arrow-left me-2"></i>Retour
                </a>
                <h1 class="h2 mb-2 mt-3">
                    <i class="fa fa-users me-3"></i>
                    Employés - {{$depart}}
                </h1>
                <p class="mb-0 opacity-75">Gérez les employés de votre département</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <button class="create-btn" data-bs-toggle="modal" data-bs-target="#createEmployeeModal">
                    <i class="fa fa-plus me-2"></i>
                    Nouveau compte
                </button>
            </div>
        </div>
    </div>

    <!-- Stats and Search Section -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="h4 mb-1 text-primary fw-bold">{{ $employees->count() }}</h3>
                        <p class="text-muted mb-0 small">Total Employés</p>
                    </div>
                    <i class="fa fa-users text-primary fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-9 mb-3">
            <div class="d-flex justify-content-end">
                <input type="text" class="search-box" placeholder="Rechercher un employé..." id="searchEmployee">
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs d-flex justify-content-center">
        <button class="filter-tab active mx-1" onclick="filterEmployees('all')">Tous</button>
        <button class="filter-tab mx-1" onclick="filterEmployees('normal')">Normal</button>
        <button class="filter-tab mx-1" onclick="filterEmployees('responsable')">Responsable</button>
        <button class="filter-tab mx-1" onclick="filterEmployees('directeur')">Directeur</button>
        <button class="filter-tab mx-1" onclick="filterEmployees('rh')">Admin</button>
    </div>

    <!-- Employees Grid -->
    @if(!$employees->isEmpty())
        <div class="employee-grid" id="employeeGrid">
            @foreach($employees as $employee)
            <div class="employee-card card h-100" data-role="{{ $employee->type ?? 'normal' }}">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            @if ($employee->profile_picture)
                                <img src='{{ route('profile.image', basename($employee->profile_picture)) }}' 
                                     class="profile-avatar rounded-circle" alt="Photo">
                            @else
                                <div class="avatar-placeholder">
                                    <i class="fa fa-user"></i>
                                </div>
                            @endif
                        </div>
                        <div class="employee-info flex-grow-1">
                            <h6 class="mb-1">{{ $employee->nom }} {{ $employee->prénom }}</h6>
                            <span class="badge badge-role role-{{ $employee->type ?? 'normal' }}">
                                {{ ucfirst($employee->type ?? 'Normal') }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="employee-details">
                        <p class="mb-2">
                            <i class="fa fa-id-card me-2 text-muted"></i>
                            <strong>Matricule:</strong> {{ $employee->matricule }}
                        </p>
                        <p class="mb-3">
                            <i class="fa fa-briefcase me-2 text-muted"></i>
                            <strong>Fonction:</strong> {{ $employee->fonction }}
                        </p>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('annuaire.employee', [
                                        'depart' => $employee->depart,
                                        'employee_nom' => $employee->nom,
                                        'employee_id' => $employee->id
                            ]) }}" class="action-btn btn-view me-1" title="Voir">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="{{ route('annuaire.employee', [
                                        'depart' => $employee->depart,
                                        'employee_nom' => $employee->nom,
                                        'employee_id' => $employee->id
                            ]) . '?edit=true' }}" class="action-btn btn-edit me-1" title="Modifier">
                            <i class="fa fa-pencil"></i>
                        </a>
                        <button type="button" class="action-btn btn-delete" 
                                data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                data-employee-id="{{ $employee->id }}" 
                                data-employee-name="{{ $employee->nom }} {{ $employee->prénom }}"
                                title="Supprimer">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="no-employees">
            <i class="fa fa-users"></i>
            <h4>Aucun employé trouvé</h4>
            <p>Il n'y a aucun employé dans ce département pour le moment.</p>
            <button class="create-btn mt-3" data-bs-toggle="modal" data-bs-target="#createEmployeeModal">
                <i class="fa fa-plus me-2"></i>Ajouter le premier employé
            </button>
        </div>
    @endif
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

<!-- Create Employee Modal -->
<div class="modal fade" id="createEmployeeModal" tabindex="-1" aria-labelledby="createEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createEmployeeModalLabel">
                    <i class="fa fa-user-plus me-2"></i>
                    Ajouter un nouvel employé
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="createEmployeeForm" action="{{ route('annuaire.employee.register', $depart) }}" method="POST" novalidate>
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 form-floating">
                                <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom" value="{{ old('nom') }}" required>
                                <label for="nom"><i class="fa fa-user me-2"></i>Nom</label>
                                <div class="invalid-feedback">Nom est requis.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 form-floating">
                                <input type="text" class="form-control" id="prénom" name="prénom" placeholder="Prénom" value="{{ old('prénom') }}" required>
                                <label for="prénom"><i class="fa fa-user me-2"></i>Prénom</label>
                                <div class="invalid-feedback">Prénom est requis.</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 form-floating">
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
                        <label for="email"><i class="fa fa-envelope me-2"></i>Email</label>
                        <div class="invalid-feedback">Entrez un email valide.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3 form-floating">
                                <input type="text" class="form-control" id="matricule" name="matricule" value="{{ old('matricule') }}" placeholder="Matricule" required>
                                <label for="matricule"><i class="fa fa-id-card me-2"></i>Matricule</label>
                                <div class="invalid-feedback">Matricule est requis.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 form-floating">
                                <select class="form-select" id="type" name="type" required>
                                    <option value="" disabled selected>Choisir le type</option>
                                    <option value="ouvrier">Normal</option>
                                    <option value="responsable">Responsable</option>
                                    <option value="directeur">Directeur</option>
                                    <option value="rh">Administrateur</option>
                                    <option value="achat">Achat</option>
                                    <option value="quality">Quality</option>
                                    <option value="commande">Commande</option>
                                    <option value="comptabilite">Comptabilite</option>
                                    <option value="recouvrement">Recouvrement</option>
                                    <option value="logistique">Logistique</option>
                                    <option value="finance">Finance</option>
                                    <option value="trisorie">Trisorie</option>
                                    <option value="system informatique">System Informatique</option>
                                </select>
                                <label for="type"><i class="fa fa-briefcase me-2"></i>Type</label>
                                <div class="invalid-feedback">Type est requis.</div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3 form-floating">
                                <input type="text" class="form-control" id="fonction" name="fonction" value="{{ old('fonction') }}" placeholder="Fonction">
                                <label for="fonction"><i class="fa fa-tag me-2"></i>Fonction</label>
                            </div>
                            <input type="hidden" id="service" name="service" value="{{ $depart }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-8">
                            <div class="mb-3 form-floating">
                                <input type="text" class="form-control" id="responsable_hiarchique" value="{{ old('responsable_hiarchique') }}" placeholder="Responsable Hiérarchique">
                                <label for="responsable_hiarchique">Responsable Hiérarchique</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-floating">
                                <input type="text" name="responsable_hiarchique" id="responsable_hiarchique_matricule" readonly class="form-control bg-light">
                                <label for="responsable_hiarchique_matricule">Matricule</label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-8">
                            <div class="mb-3 form-floating">
                                <input type="text" class="form-control" id="directeur" value="{{ old('directeur') }}" placeholder="Directeur">
                                <label for="directeur">Directeur</label>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-floating">
                                <input type="text" name="directeur" id="directeur_matricule" readonly class="form-control bg-light">
                                <label for="directeur_matricule">Matricule</label>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <div class="form-floating flex-grow-1">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                            <label for="password"><i class="fa fa-lock me-2"></i>Mot de passe</label>
                            <div class="invalid-feedback">Le mot de passe est requis (min. 8 caractères).</div>
                        </div>
                        <button type="button" class="btn btn-outline-secondary" id="togglePasswordVisibility">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>

                    <div class="mb-3 form-floating">
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirmation" required>
                        <label for="password_confirmation"><i class="fa fa-lock me-2"></i>Confirmation du mot de passe</label>
                        <div class="invalid-feedback">La confirmation du mot de passe ne correspond pas.</div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa fa-plus me-2"></i>Créer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Variables for autocomplete
var responsables = {!! json_encode($responsables) !!};
var directeurs = {!! json_encode($directeurs) !!};

// Search functionality
document.getElementById('searchEmployee').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const employeeCards = document.querySelectorAll('.employee-card');
    
    employeeCards.forEach(card => {
        const employeeName = card.querySelector('h6').textContent.toLowerCase();
        const employeeMatricule = card.querySelector('.employee-details p:first-child').textContent.toLowerCase();
        const employeeFonction = card.querySelector('.employee-details p:last-child').textContent.toLowerCase();
        
        if (employeeName.includes(searchTerm) || employeeMatricule.includes(searchTerm) || employeeFonction.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Filter functionality
function filterEmployees(role) {
    const employeeCards = document.querySelectorAll('.employee-card');
    const filterTabs = document.querySelectorAll('.filter-tab');
    
    // Update active tab
    filterTabs.forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
    
    employeeCards.forEach(card => {
        if (role === 'all' || card.dataset.role === role) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Delete modal functionality
document.getElementById('deleteModal').addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    const employeeId = button.getAttribute('data-employee-id');
    const employeeName = button.getAttribute('data-employee-name');
    
    document.getElementById('employeeNameToDelete').textContent = employeeName;
    document.getElementById('deleteForm').action = `/annuaire/employee/${employeeId}`;
});

// Password toggle
document.getElementById('togglePasswordVisibility').addEventListener('click', function() {
    const passwordField = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});

// Form validation
document.getElementById('createEmployeeForm').addEventListener('submit', function(event) {
    const form = event.target;
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    // Password confirmation check
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;
    
    if (password !== confirmation) {
        document.getElementById('password_confirmation').classList.add('is-invalid');
        isValid = false;
    } else {
        document.getElementById('password_confirmation').classList.remove('is-invalid');
    }
    
    if (!isValid) {
        event.preventDefault();
        event.stopPropagation();
    }
});
</script>

@endsection