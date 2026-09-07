@extends('layouts.app')
@section('title', 'Permissions d’absence')
@section('content')
<section class="container">
    <div class="section-heading"><div><span class="eyebrow">VOS DÉMARCHES RH</span><h1 class="h3">Permissions d’absence</h1></div><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#absenceModal">Nouvelle demande</button></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Collaborateur</th><th>Date demandée</th><th>Type</th><th>Motif</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
    @forelse($absences as $absence)
        <tr><td>{{ $absence->demande->user->nom }} {{ $absence->demande->user->prénom }}</td><td>{{ \Carbon\Carbon::parse($absence->date_demandé)->format('d/m/Y') }}</td><td>{{ $absence->absence_type }}</td><td>{{ $absence->motif }}</td><td><span class="badge {{ $absence->demande->status === 'Validé' ? 'text-bg-success' : ($absence->demande->status === 'Refusé' ? 'text-bg-danger' : 'text-bg-secondary') }}">{{ $absence->demande->status }}</span></td><td>
        @if(auth()->user()->isRH() && $absence->demande->user_id !== auth()->id() && $absence->demande->status === 'En attente')
            <form method="POST" action="{{ route('absence.decide', $absence) }}" class="d-flex gap-2">@csrf @method('PUT')<button class="btn btn-sm btn-outline-success" name="status" value="Validé">Accepter</button><button class="btn btn-sm btn-outline-danger" name="status" value="Refusé">Refuser</button></form>
        @else <span class="text-muted">—</span> @endif
        </td></tr>
    @empty <tr><td colspan="6" class="py-5 text-muted">Aucune permission demandée pour le moment.</td></tr>
    @endforelse
    </tbody></table></div><div class="mt-3">{{ $absences->links() }}</div>
</section>
<div class="modal fade" id="absenceModal" tabindex="-1" aria-labelledby="absenceTitle" aria-hidden="true"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h2 class="modal-title h5" id="absenceTitle">Nouvelle permission</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div>
    <form action="{{ route('absence.store') }}" method="POST">@csrf<div class="modal-body">
        <div class="mb-3"><label class="form-label" for="absenceDate">Date souhaitée</label><input class="form-control" type="date" id="absenceDate" name="date_demandé" min="{{ today()->toDateString() }}" value="{{ old('date_demandé', today()->toDateString()) }}" required></div>
        <div class="mb-3"><label class="form-label" for="absenceType">Type de permission</label><select class="form-select" id="absenceType" name="absence_type">@foreach(['Personnelle', 'Médicale', 'Administrative'] as $type)<option @selected(old('absence_type') === $type)>{{ $type }}</option>@endforeach</select></div>
        <div><label class="form-label" for="absenceMotif">Motif</label><textarea class="form-control" id="absenceMotif" name="motif" rows="3" required maxlength="1000">{{ old('motif') }}</textarea></div>
    </div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button><button class="btn btn-primary">Envoyer la demande</button></div></form>
</div></div></div>
@endsection
