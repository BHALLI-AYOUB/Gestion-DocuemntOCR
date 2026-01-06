@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Modifier le fichier: {{ $file->original_name }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('files.update', $file->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Type de fichier</label>
                    <select name="type" class="form-select" required>
                        <option value="document" {{ $file->type == 'document' ? 'selected' : '' }}>Document</option>
                        <option value="image" {{ $file->type == 'image' ? 'selected' : '' }}>Image</option>
                        <option value="archive" {{ $file->type == 'archive' ? 'selected' : '' }}>Archive</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $file->description }}</textarea>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('files.show', $file->id) }}" class="btn btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection