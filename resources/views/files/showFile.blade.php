@extends('layouts.app')
@section('title', 'Document')
@section('content')
<div class="container">
    <div class="section-heading"><h1 class="h3">{{ $file->original_name }}</h1><a href="{{ route('files.department', $file->department) }}" class="btn btn-outline-secondary">Retour au département</a></div>
    <div class="card"><div class="card-body p-4">
        <span class="eyebrow">FICHE DOCUMENT</span>
        <div class="row g-4">
            <div class="col-md-6"><p><strong>Type :</strong> {{ $file->type }}</p><p><strong>Département :</strong> {{ str_replace('_', ' ', $file->department) }}</p><p><strong>Ajouté le :</strong> {{ $file->created_at->format('d/m/Y H:i') }}</p><p><strong>Par :</strong> {{ $file->user?->nom }} {{ $file->user?->prénom }}</p></div>
            <div class="col-md-6"><strong>Description</strong><p class="text-muted mt-2">{{ $file->description ?: 'Aucune description.' }}</p><span class="badge text-bg-light">{{ $file->isOcrProcessed() ? 'Texte disponible' : 'OCR à traiter' }}</span></div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="{{ route('files.downloadSingle', $file) }}" class="btn btn-primary"><i class="fa fa-download me-2"></i>Télécharger</a>
            <a href="{{ route('files.viewSingle', $file) }}" target="_blank" rel="noopener" class="btn btn-outline-secondary">Consulter</a>
            <a href="{{ route('files.ocr', $file) }}" class="btn btn-outline-secondary">Reconnaissance OCR</a>
            <a href="{{ route('files.edit', $file) }}" class="btn btn-outline-secondary">Modifier</a>
        </div>
        @if($file->hasOcrText())<hr class="my-4"><h2 class="h6">Texte du document</h2><pre class="p-3 bg-light rounded" style="white-space:pre-wrap">{{ $file->ocr_text }}</pre>@endif
    </div></div>
</div>
@endsection
