@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-users me-2"></i>
            Utilisateurs du département : <span class="text-primary">{{ $department }}</span>
        </h2>
        <a href="{{ route('files.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>

    <!-- Affectations spécifiques au département -->
    @if($assignments->count() > 0)
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-user-check me-2"></i>
                Utilisateurs affectés spécifiquement ({{ $assignments->count() }})
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom complet</th>
                            <th>Service d'origine</th>
                            <th>Fonction</th>
                            <th>Affecté par</th>
                            <th>Date d'affectation</th>
                            @if(auth()->user()->isRh())
                            <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ strtoupper(substr($assignment->user->nom, 0, 1)) }}{{ strtoupper(substr($assignment->user->prénom, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $assignment->user->nom }} {{ $assignment->user->prénom }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $assignment->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $assignment->user->service ?? 'Non défini' }}</span>
                            </td>
                            <td>{{ $assignment->user->fonction ?? 'Non définie' }}</td>
                            <td>
                                @if($assignment->assignedBy)
                                    {{ $assignment->assignedBy->nom }} {{ $assignment->assignedBy->prénom }}
                                @else
                                    <span class="text-muted">Non défini</span>
                                @endif
                            </td>
                            <td>{{ $assignment->assigned_at->format('d/m/Y H:i') }}</td>
                            @if(auth()->user()->isRh())
                            <td>
                                <form action="{{ route('files.remove-assignment') }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="user_id" value="{{ $assignment->user->id }}">
                                    <input type="hidden" name="department_name" value="{{ $department }}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette affectation ?')"
                                            title="Supprimer l'affectation">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Utilisateurs du service correspondant -->
    @if($serviceUsers->count() > 0)
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="fas fa-users me-2"></i>
                Utilisateurs du service "{{ $department }}" ({{ $serviceUsers->count() }})
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom complet</th>
                            <th>Matricule</th>
                            <th>Fonction</th>
                            <th>Type</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($serviceUsers as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                        {{ strtoupper(substr($user->nom, 0, 1)) }}{{ strtoupper(substr($user->prénom, 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $user->nom }} {{ $user->prénom }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $user->matricule ?? 'Non défini' }}</span>
                            </td>
                            <td>{{ $user->fonction ?? 'Non définie' }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $user->type ?? 'Non défini' }}</span>
                            </td>
                            <td>
                                <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                    {{ $user->email }}
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Message si aucun utilisateur -->
    @if($assignments->count() == 0 && $serviceUsers->count() == 0)
    <div class="alert alert-info text-center">
        <i class="fas fa-info-circle fa-3x mb-3"></i>
        <h4>Aucun utilisateur trouvé</h4>
        <p>Il n'y a aucun utilisateur affecté à ce département pour le moment.</p>
        @if(auth()->user()->isRh())
        <a href="{{ route('files.index') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Affecter des utilisateurs
        </a>
        @endif
    </div>
    @endif
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: bold;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.card-header h5 {
    margin: 0;
}

.badge {
    font-size: 0.75em;
}
</style>
@endsection