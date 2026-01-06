@extends('layouts.app')
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@push('vite')
    @vite(['resources/js/showDepart.js'])
@endpush

@section('content')
<style>
.department-card i {
    color: #0d6efd;
}
.scan-progress {
    height: 8px;
}
.scan-preview {
    max-height: 200px;
    overflow-y: auto;
}
#scanFallback {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    padding: 1rem;
    margin-top: 1rem;
}
#fallbackMessage {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 1rem;
}
.file-preview-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}
.file-preview {
    width: 120px;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 5px;
    position: relative;
    background: #f8f9fa;
    cursor: pointer;
    transition: 0.3s;
}
.file-preview:hover {
    opacity: 0.7;
    transform: scale(1.02);
}
.file-preview img {
    max-width: 100%;
    max-height: 100px;
    display: block;
    margin: 0 auto;
}
.file-preview .file-name {
    font-size: 12px;
    word-break: break-all;
    text-align: center;
    margin-top: 5px;
}
.remove-file {
    position: absolute;
    top: -5px;
    right: -5px;
    background: red;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
    z-index: 10;
}
.remove-file:hover {
    background: darkred;
}
.upload-progress {
    margin-top: 15px;
    display: none;
}
.progress-bar {
    transition: width 0.3s ease;
}

/* Modal pour l'aperçu agrandi */
.file-preview-modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.9);
    overflow: auto;
}

.file-preview-modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 90%;
    margin-top: 50px;
}

.file-preview-modal-close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

.file-preview-modal-close:hover {
    color: #ccc;
}

.file-preview-modal-caption {
    margin: auto;
    display: block;
    width: 80%;
    text-align: center;
    color: #fff;
    padding: 10px 0;
    font-size: 16px;
}

</style>

<div class="container mt-4">
    <div class="row my-3">
        <h2 class="col">
            <a href="{{ route('files.index') }}" class="nav-link d-inline">
                <button class="btn btn-sm btn-secondary me-2">
                    <i class="fa fa-angle-left" aria-hidden="true"></i>
                </button>
            </a>
            <b class="border-bottom border-black border-2 no-break" style="color: black;">
                <em>Gestion des Fichiers par Département</em>
            </b>
            <em>{{ __('Documents - Département : ' . $currentDepartment) }}</em>
        </h2>
    </div>

    <!-- Bouton pour afficher le formulaire -->
    <div class="mb-3">
        <button class="btn btn-sm btn-warning" type="button" onclick="toggleUploadForm()">
            <i class="fa fa-upload me-2"></i> {{ __('Uploader des fichiers') }}
        </button>
    </div>

    <div id="uploadFormContainer" style="display: none;">
        <form id="uploadFileForm" action="{{ route('annuaire.upload.file', $currentDepartment) }}" method="POST" enctype="multipart/form-data" class="mb-4 border p-3 rounded bg-light">
            @csrf
            <h5 class="mb-3" style="color: black;">Ajouter des fichiers</h5>
            
            <div id="filesPreviewContainer" class="mb-3">
                <h6 style="color: black;">Fichiers sélectionnés (<span id="fileCount">0</span>) :</h6>
                <div id="filesPreviewContent" class="file-preview-container"></div>
            </div>

            <div class="mb-3">
                <label for="document_files" class="form-label" style="color: black;">Fichiers</label>
                <input class="form-control" type="file" id="document_files" name="document_files[]" multiple
                       onchange="previewFiles()">
                <div class="form-text">Formats acceptés: PDF, DOC, DOCX, JPG, PNG (max 5MB par fichier)</div>
                <div id="filesError" class="text-danger small mt-1" style="display: none;"></div>
            </div>

            <div class="mb-3">
                <label for="document_type" class="form-label" style="color: black;">Type de document</label>
                <select class="form-select" id="document_type" name="document_type" required>
                    <option value="" disabled selected>Choisir le type de document</option>
                    <option value="Facture">Facture</option>
                    <option value="BC">Bon de Commande (BC)</option>
                    <option value="BR">Bon de Réception (BR)</option>
                    <option value="CNSS">CNSS</option>
                    <option value="CV">CV</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="document_description" class="form-label" style="color: black;">Description (optionnel)</label>
                <textarea class="form-control" id="document_description" name="document_description" rows="3"></textarea>
            </div>

            <!-- Barre de progression -->
            <div class="upload-progress" id="uploadProgress">
                <div class="progress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                </div>
                <div class="text-center mt-2">
                    <span id="uploadStatus">Préparation de l'upload...</span>
                </div>
            </div>

            <button type="submit" id="confirmUploadBtn" class="btn btn-primary" disabled>
                <i class="fa fa-upload me-1"></i> Uploader les fichiers
            </button>
        </form>
    </div>

    <div class="row mt-4">
        @php
            $types = ['Facture', 'BC', 'BR', 'CNSS', 'CV'];
            $countByType = $files->groupBy('type')->map->count();
        @endphp

        @foreach($types as $type)
            @if($count = $countByType[$type] ?? 0)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <a class="nav-link card department-card h-100"
                   href="{{ route('files.byType', [
                       'department' => $currentDepartment,
                       'type' => $type
                   ]) }}">
                    <div class="card-body text-center">
                        <i class="fas fa-file-alt fa-3x mb-3"></i>
                        <h5 class="card-title">{{ $type }}</h5>
                        <p class="text-muted">{{ $count }} fichier(s)</p>
                    </div>
                </a>
            </div>
            @endif
        @endforeach
    </div>
</div>

<!-- Modal pour l'aperçu agrandi -->
<div id="filePreviewModal" class="file-preview-modal">
    <span class="file-preview-modal-close" onclick="closePreviewModal()">&times;</span>
    <div id="filePreviewModalContent" class="file-preview-modal-content"></div>
    <div id="filePreviewModalCaption" class="file-preview-modal-caption"></div>
</div>

<script>
// Variables globales
const existingFiles = @json($existingFiles ?? []);
let selectedFiles = [];

// Fonction pour afficher/masquer le formulaire d'upload
function toggleUploadForm() {
    const container = document.getElementById('uploadFormContainer');
    container.style.display = container.style.display === 'none' ? 'block' : 'none';
    if (container.style.display === 'block') {
        resetUploadForm();
    }
}

// Fonction pour réinitialiser le formulaire
function resetUploadForm() {
    document.getElementById('document_files').value = '';
    document.getElementById('filesPreviewContent').innerHTML = '';
    document.getElementById('fileCount').textContent = '0';
    document.getElementById('filesError').style.display = 'none';
    document.getElementById('confirmUploadBtn').disabled = true;
    document.getElementById('uploadProgress').style.display = 'none';
    selectedFiles = [];
}

// Fonction principale pour prévisualiser les fichiers
function previewFiles() {
    const filesInput = document.getElementById('document_files');
    const filesError = document.getElementById('filesError');
    const previewContainer = document.getElementById('filesPreviewContent');
    const uploadBtn = document.getElementById('confirmUploadBtn');
    const fileCount = document.getElementById('fileCount');

    // Réinitialiser l'affichage
    filesError.style.display = 'none';
    previewContainer.innerHTML = '';
    uploadBtn.disabled = true;

    if (filesInput.files.length > 0) {
        selectedFiles = Array.from(filesInput.files);
        let duplicateFiles = [];
        let oversizedFiles = [];

        // Vérification des fichiers
        selectedFiles.forEach(file => {
            if (existingFiles.includes(file.name)) {
                duplicateFiles.push(file.name);
            }
            if (file.size > 5 * 1024 * 1024) {
                oversizedFiles.push(file.name);
            }
        });

        // Affichage des erreurs
        if (duplicateFiles.length > 0 || oversizedFiles.length > 0) {
            let errorMessage = '';
            if (duplicateFiles.length > 0) {
                errorMessage += `Fichiers existants: ${duplicateFiles.join(', ')}<br>`;
            }
            if (oversizedFiles.length > 0) {
                errorMessage += `Fichiers trop volumineux (max 5MB): ${oversizedFiles.join(', ')}`;
            }
            
            filesError.innerHTML = errorMessage;
            filesError.style.display = 'block';
            filesInput.value = '';
            selectedFiles = [];
            return;
        }

        // Affichage des previews
        selectedFiles.forEach((file, index) => {
            const previewDiv = createFilePreview(file, index);
            previewContainer.appendChild(previewDiv);
        });

        fileCount.textContent = selectedFiles.length;
        uploadBtn.disabled = false;
    } else {
        fileCount.textContent = '0';
        selectedFiles = [];
    }
}

// Fonction pour créer un aperçu de fichier
function createFilePreview(file, index) {
    const fileType = file.type;
    const previewDiv = document.createElement('div');
    previewDiv.className = 'file-preview';
    previewDiv.dataset.index = index;

    let previewContent = '';
    if (fileType === 'application/pdf') {
        previewContent = `
            <i class="fa fa-file-pdf fa-3x text-danger"></i>
            <span class="file-name">${file.name}</span>
        `;
    } else if (fileType.startsWith('image/')) {
        previewContent = `
            <img src="${URL.createObjectURL(file)}" alt="${file.name}">
            <span class="file-name">${file.name}</span>
        `;
    } else {
        previewContent = `
            <i class="fa fa-file fa-3x text-primary"></i>
            <span class="file-name">${file.name}</span>
        `;
    }

    previewDiv.innerHTML = `
        ${previewContent}
        <span class="remove-file" onclick="removeFile(${index}, event)">×</span>
    `;

    // Ajouter l'événement click pour l'aperçu (sauf sur le bouton de suppression)
    previewDiv.addEventListener('click', function(e) {
        if (!e.target.classList.contains('remove-file')) {
            openFilePreview(file);
        }
    });

    return previewDiv;
}

// Fonction pour supprimer un fichier
function removeFile(index, event) {
    if (event) {
        event.stopPropagation();
    }
    
    // Supprimer le fichier de la liste
    selectedFiles.splice(index, 1);
    
    // Recréer l'objet FileList
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => dataTransfer.items.add(file));
    document.getElementById('document_files').files = dataTransfer.files;
    
    // Rafraîchir l'affichage
    previewFiles();
}

// Fonction pour ouvrir l'aperçu agrandi
function openFilePreview(file) {
    const modal = document.getElementById('filePreviewModal');
    const modalContent = document.getElementById('filePreviewModalContent');
    const modalCaption = document.getElementById('filePreviewModalCaption');
    
    modal.style.display = "block";
    modalCaption.innerHTML = file.name;
    
    if (file.type === 'application/pdf') {
        modalContent.innerHTML = `
            <embed src="${URL.createObjectURL(file)}" type="application/pdf" 
                   width="100%" height="80vh" style="min-height: 600px;">
        `;
    } else if (file.type.startsWith('image/')) {
        modalContent.innerHTML = `
            <img src="${URL.createObjectURL(file)}" style="max-width: 100%; max-height: 80vh; display: block; margin: 0 auto;">
        `;
    } else {
        modalContent.innerHTML = `
            <div class="text-center p-5" style="color: white;">
                <i class="fa fa-file fa-5x text-primary mb-3"></i>
                <h4>${file.name}</h4>
                <p>Taille: ${(file.size / 1024 / 1024).toFixed(2)} MB</p>
                <p>Type: ${file.type || 'Non défini'}</p>
            </div>
        `;
    }
}

// Fonction pour fermer l'aperçu agrandi
function closePreviewModal() {
    document.getElementById('filePreviewModal').style.display = "none";
    // Nettoyer le contenu pour libérer la mémoire
    document.getElementById('filePreviewModalContent').innerHTML = '';
}

// Fermer quand on clique en dehors du contenu
window.onclick = function(event) {
    const modal = document.getElementById('filePreviewModal');
    if (event.target === modal) {
        closePreviewModal();
    }
}

// Fermer avec la touche Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closePreviewModal();
    }
});

// Gestion de l'upload avec progression - VERSION CORRIGÉE
document.getElementById('uploadFileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const filesInput = document.getElementById('document_files');
    const documentType = document.getElementById('document_type').value;
    
    if (filesInput.files.length === 0) {
        Swal.fire('Erreur', 'Veuillez sélectionner au moins un fichier', 'error');
        return;
    }
    
    if (!documentType) {
        Swal.fire('Erreur', 'Veuillez sélectionner un type de document', 'error');
        return;
    }

    const form = e.target;
    const formData = new FormData(form);
    const progressBar = document.querySelector('.progress-bar');
    const uploadStatus = document.getElementById('uploadStatus');
    const uploadProgress = document.getElementById('uploadProgress');
    
    // Afficher la barre de progression
    uploadProgress.style.display = 'block';
    progressBar.style.width = '0%';
    uploadStatus.textContent = 'Début de l\'upload...';
    document.getElementById('confirmUploadBtn').disabled = true;
    
    const xhr = new XMLHttpRequest();
    xhr.open('POST', form.action, true);
    
    // Ajouter le header pour les requêtes AJAX Laravel
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    
    // Gestion de la progression
    xhr.upload.onprogress = function(e) {
        if (e.lengthComputable) {
            const percentComplete = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percentComplete + '%';
            uploadStatus.textContent = `Upload en cours... ${percentComplete}%`;
        }
    };
    
    // Gestion de la réponse
    xhr.onload = function() {
        let response;
        
        try {
            response = JSON.parse(xhr.responseText);
        } catch (e) {
            console.error('Erreur de parsing JSON:', e);
            console.log('Réponse serveur brute:', xhr.responseText);
            
            Swal.fire({
                title: 'Erreur',
                text: 'Réponse serveur invalide. Vérifiez la console pour plus de détails.',
                icon: 'error'
            });
            
            document.getElementById('confirmUploadBtn').disabled = false;
            uploadProgress.style.display = 'none';
            return;
        }
        
        if (xhr.status >= 200 && xhr.status < 300) {
            // Succès
            if (response.success) {
                progressBar.style.width = '100%';
                uploadStatus.textContent = 'Upload terminé!';
                
                Swal.fire({
                    title: 'Succès',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.reload();
                });
            } else {
                // Succès HTTP mais erreur applicative
                Swal.fire({
                    title: 'Information',
                    text: response.message,
                    icon: 'info'
                });
            }
        } else {
            // Erreur HTTP
            Swal.fire({
                title: 'Erreur',
                text: response.message || `Erreur serveur (${xhr.status})`,
                icon: 'error'
            });
        }
        
        // Réactiver le bouton et masquer la progression
        document.getElementById('confirmUploadBtn').disabled = false;
        uploadProgress.style.display = 'none';
    };
    
    // Gestion des erreurs réseau
    xhr.onerror = function() {
        Swal.fire('Erreur', 'Erreur de connexion réseau', 'error');
        document.getElementById('confirmUploadBtn').disabled = false;
        uploadProgress.style.display = 'none';
    };
    
    // Gestion du timeout
    xhr.ontimeout = function() {
        Swal.fire('Erreur', 'Timeout - l\'upload a pris trop de temps', 'error');
        document.getElementById('confirmUploadBtn').disabled = false;
        uploadProgress.style.display = 'none';
    };
    
    // Définir un timeout de 5 minutes
    xhr.timeout = 300000;
    
    // Envoyer la requête
    xhr.send(formData);
});

// Initialisation au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    // Réinitialiser le formulaire si nécessaire
    resetUploadForm();
});
</script>
@endsection