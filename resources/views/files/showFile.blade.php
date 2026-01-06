@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h4>{{ $file->original_name }}</h4>
                <a href="{{ route('files.department', $file->department) }}" 
                   class="btn btn-sm btn-secondary">
                    Retour
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Type:</strong> {{ $file->type }}</p>
                    <p><strong>Département:</strong> {{ $file->department }}</p>
                    <p><strong>Uploadé le:</strong> {{ $file->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Par:</strong> {{ $file->user->name }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Description:</strong></p>
                    <p>{{ $file->description ?? 'Aucune description' }}</p>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ Storage::url($file->path) }}" 
                   class="btn btn-primary" download>
                    <i class="fa fa-download me-2"></i>Télécharger
                </a>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="uploadFileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Uploader un fichier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('files.store', $department) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Fichier</label>
                        <input type="file" class="form-control" name="file" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select" name="type" required>
                            <option value="">Sélectionner...</option>
                            <option value="document">Document</option>
                            <option value="image">Image</option>
                            <option value="archive">Archive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Uploader</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- juste avant la fin de ton contenu -->
<a href="{{ route('files.ocr', $file->id) }}"
   class="btn btn-sm btn-success">
  <i class="fa fa-file-text"></i> OCR
</a>
@endsection