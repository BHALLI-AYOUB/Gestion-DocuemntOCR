@extends('layouts.app')

@section('content')
<style>
@media print {
    .btn, .download-btn, .print-btn, form { display: none !important; }
}

/* Variables CSS modernes */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    --danger-gradient: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
    --warning-gradient: linear-gradient(135deg, #fdbb2d 0%, #22c1c3 100%);
    --info-gradient: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
    --dark-gradient: linear-gradient(135deg, #2d3436 0%, #636e72 100%);
    --glass-bg: rgba(255, 255, 255, 0.25);
    --glass-border: rgba(255, 255, 255, 0.18);
    --shadow-soft: 0 8px 32px rgba(31, 38, 135, 0.37);
    --shadow-hover: 0 15px 40px rgba(31, 38, 135, 0.5);
}

/* Glassmorphism effects */
.glass-card {
    background: var(--glass-bg);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-radius: 20px;
    border: 1px solid var(--glass-border);
    box-shadow: var(--shadow-soft);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.glass-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
}

/* Header moderne */
.modern-header {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-radius: 25px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: #2d3436;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.05);
}

.modern-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" patternUnits="userSpaceOnUse" width="100" height="100"><circle cx="25" cy="25" r="1" fill="gray" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="gray" opacity="0.1"/><circle cx="50" cy="10" r="1" fill="gray" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    pointer-events: none;
}

/* Boutons modernes */
.btn-modern {
    border: none;
    border-radius: 15px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.btn-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.btn-modern:hover::before {
    left: 100%;
}

.btn-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Cards de fichiers modernes */
.file-card-modern {
    background: white;
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0,0,0,0.05);
    position: relative;
    overflow: hidden;
}

.file-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--primary-gradient);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.file-card-modern:hover::before {
    transform: scaleX(1);
}

.file-card-modern:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* Icônes de fichiers */
.file-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    margin-bottom: 1rem;
}

/* Barre de recherche moderne */
.search-container {
    position: relative;
    max-width: 300px;
}

.search-input {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border: 2px solid transparent;
    border-radius: 25px;
    padding: 0.75rem 1rem 0.75rem 3rem;
    transition: all 0.3s ease;
    width: 100%;
}

.search-input:focus {
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    outline: none;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

/* Animations */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slideInUp 0.6s ease-out;
}

/* States pour fichiers archivés */
.archived-file {
    opacity: 0.6;
    filter: grayscale(0.3);
}

.archived-file:hover {
    opacity: 1;
    filter: grayscale(0);
}

/* Modal PDF moderne */
.modal-modern .modal-content {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}

.modal-header-modern {
    background: var(--success-gradient);
    border: none;
    padding: 1.5rem 2rem;
    position: relative;
}

.modal-header-modern::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    right: 0;
    height: 10px;
    background: linear-gradient(to bottom, rgba(0,0,0,0.1), transparent);
}

/* SweetAlert2 personnalisé */
.swal-modern {
    border-radius: 20px !important;
    border: none !important;
}

.swal-title-modern {
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
}

/* Responsive amélioré */
@media (max-width: 768px) {
    .modern-header {
        padding: 1.5rem;
        text-align: center;
    }
    
    .modern-header .row {
        flex-direction: column;
        gap: 1rem;
    }
    
    .file-card-modern {
        margin-bottom: 1rem;
    }
    
    .search-container {
        max-width: 100%;
        margin-bottom: 1rem;
    }
}

/* États de chargement */
.loading-skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Badges modernes */
.badge-modern {
    background: var(--info-gradient);
    border-radius: 12px;
    padding: 0.5rem 1rem;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    color: white;
}

/* Effets de scroll */
.scroll-container {
    scrollbar-width: thin;
    scrollbar-color: #667eea transparent;
}

.scroll-container::-webkit-scrollbar {
    width: 8px;
}

.scroll-container::-webkit-scrollbar-track {
    background: transparent;
}

.scroll-container::-webkit-scrollbar-thumb {
    background: var(--primary-gradient);
    border-radius: 4px;
}
</style>

<div class="container-fluid py-4">
    <!-- Header moderne avec glassmorphism -->
    <div class="modern-header animate-slide-up">
        <div class="row align-items-center">
            <div class="col-md-2">
                <a href="{{ route('files.department', ['department' => $selectedDepartment]) }}"
                    class="btn btn-modern bg-white text-dark border border-dark border-opacity-25">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>
            
            <div class="col-md-6 text-center">
                <h1 class="mb-2 fw-bold">
                    <i class="fas fa-folder-open me-3 text-primary"></i>Gestionnaire de Fichiers
                </h1>
                <div class="badge-modern d-inline-block">
                    <i class="fas fa-tag me-1"></i>{{ $type }}
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="search-container ms-auto">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="fileSearch" class="form-control search-input"
                           placeholder="Rechercher un fichier...">
                </div>
            </div>
        </div>
    </div>

    <!-- Contrôles des fichiers archivés -->
    @if($files->filter(fn($f) => $f->trashed())->count())
        <div class="mb-4 animate-slide-up" style="animation-delay: 0.2s;">
            @if(auth()->user()->isRH())
                <button id="toggleArchivedBtn" class="btn btn-modern"
                         style="background: var(--warning-gradient); color: white;">
                    <i class="fas fa-eye-slash me-2"></i>Afficher les fichiers archivés
                </button>
            @endif
        </div>
    @endif

    <!-- Grille de fichiers modernisée -->
    <div class="row g-4">
        @forelse($files as $index => $file)
            @php $isArchived = $file->trashed(); @endphp
            <div class="col-lg-4 col-md-6 file-card {{ $isArchived ? 'archived-file d-none' : '' }} animate-slide-up"
                  style="animation-delay: {{ $index * 0.1 }}s;">
                <div class="file-card-modern h-100">
                    <!-- Icône de fichier avec gradient -->
                    <div class="file-icon mx-auto" style="background: var(--primary-gradient);">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    
                    <!-- Informations du fichier -->
                    <div class="text-center mb-3">
                        <h5 class="fw-bold text-dark mb-2">{{ $file->original_name }}</h5>
                        <div class="row text-muted small">
                            <div class="col-12 mb-1">
                                <i class="fas fa-building me-1 text-primary"></i>
                                <strong>Département:</strong> {{ $file->department }}
                            </div>
                            <div class="col-12 mb-1">
                                <i class="fas fa-tag me-1 text-success"></i>
                                <strong>Type:</strong> {{ $file->type }}
                            </div>
                            <div class="col-12">
                                <i class="fas fa-calendar me-1 text-info"></i>
                                <strong>Date:</strong> {{ $file->created_at->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- Actions principales -->
                    <div class="d-flex gap-2 mb-3">
                        <button class="btn btn-modern flex-fill"
                                 style="background: var(--info-gradient); color: white;"
                                data-bs-toggle="modal" data-bs-target="#pdfModal"
                                 onclick="changePdf({{ $file->id }})">
                            <i class="fas fa-eye me-1"></i>Voir PDF
                        </button>
                        
                        <form action="{{ route('files.ocr', $file->id) }}" method="POST" class="flex-fill">
                            @csrf
                            <button type="submit" class="btn btn-modern w-100"
                                     style="background: var(--success-gradient); color: white;">
                                <i class="fas fa-magic me-1"></i>OCR
                            </button>
                        </form>
                    </div>

                    <div class="border-top border-opacity-25 pt-3">
                        @if($isArchived && auth()->user()->isRH())
                            <form action="{{ route('files.restore', $file->id) }}" method="POST" class="archive-restore-form">
                                @csrf
                                <button type="button" class="btn btn-modern w-100 restore-btn"
                                         style="background: var(--success-gradient); color: white;">
                                    <i class="fas fa-undo me-2"></i>Restaurer ce fichier
                                </button>
                            </form>
                        @else
                            <form action="{{ route('files.destroy', $file->id) }}" method="POST" class="archive-restore-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-modern w-100 archive-btn"
                                        style="background: var(--danger-gradient); color: white;">
                                    <i class="fas fa-trash me-2"></i>Supprimer
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-folder-open text-muted" style="font-size: 5rem; opacity: 0.3;"></i>
                    </div>
                    <h4 class="text-muted mb-2">Aucun fichier trouvé</h4>
                    <p class="text-muted">Il n'y a aucun fichier de type "{{ $type }}" dans ce département.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal PDF modernisée -->
<div class="modal fade modal-modern" id="pdfModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <!-- Header moderne avec gradient -->
            <div class="modal-header modal-header-modern text-white">
                <div class="d-flex align-items-center w-100">
                    <button type="button" class="btn btn-modern text-white border border-white border-opacity-50 me-4"
                             data-bs-dismiss="modal">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </button>
                    
                    <div class="flex-grow-1">
                        <h4 class="mb-0 fw-bold">
                            <i class="fas fa-file-pdf me-2"></i>
                            Visionneuse PDF - {{ strtoupper($type) }}
                        </h4>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button class="btn btn-modern text-white border border-white border-opacity-50"
                                 onclick="downloadCurrentPdf()">
                            <i class="fas fa-download me-1"></i>Télécharger
                        </button>
                        <button class="btn btn-modern text-white border border-white border-opacity-50"
                                 onclick="printCurrentPdf()">
                            <i class="fas fa-print me-1"></i>Imprimer
                        </button>
                    </div>
                </div>
            </div>

            <!-- Contenu PDF -->
            <div class="modal-body p-0">
                @foreach($files as $index => $file)
                <div class="pdf-container {{ $index === 0 ? 'd-block' : 'd-none' }}"
                      id="pdf-container-{{ $file->id }}"
                     data-file-id="{{ $file->id }}"
                     data-download-url="{{ route('files.downloadSingle', $file->id) }}"
                     data-view-url="{{ route('files.viewSingle', $file->id) }}">
                    
                    <div class="pdf-viewer">
                        @if(pathinfo($file->path, PATHINFO_EXTENSION) === 'pdf')
                            <iframe src="{{ route('files.viewSingle', $file->id) }}#toolbar=1&navpanes=1&scrollbar=1"
                                     style="width: 100%; height: calc(100vh - 100px); border: none;"></iframe>
                        @else
                            <div class="d-flex align-items-center justify-content-center" style="height: calc(100vh - 100px);">
                                <div class="text-center">
                                    <div class="mb-4">
                                        <i class="fas fa-file-alt text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                    <h5 class="text-muted mb-3">Prévisualisation non disponible</h5>
                                    <p class="text-muted mb-4">Ce type de fichier ne peut pas être prévisualisé</p>
                                    <a href="{{ route('files.downloadSingle', $file->id) }}"
                                        class="btn btn-modern" style="background: var(--primary-gradient); color: white;">
                                        <i class="fas fa-download me-2"></i>Télécharger le fichier
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentFileId = null;

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    const firstContainer = document.querySelector('.pdf-container');
    if (firstContainer) {
        currentFileId = firstContainer.dataset.fileId;
    }
    
    initializeAnimations();
    initializeSearch();
    initializeArchiveToggle();
    initializeActionButtons();
});

// Animations au scroll
function initializeAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    document.querySelectorAll('.animate-slide-up').forEach(el => {
        observer.observe(el);
    });
}

// Recherche améliorée avec debounce
function initializeSearch() {
    const fileSearch = document.getElementById('fileSearch');
    if (fileSearch) {
        const debouncedFilter = debounce(filterFiles, 300);
        fileSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            debouncedFilter(searchTerm);
        });
    }
}

// Fonction debounce pour optimiser la recherche
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Filtrage des fichiers
function filterFiles(searchTerm = '') {
    const fileCards = document.querySelectorAll('.file-card');
    let visibleCount = 0;
    
    fileCards.forEach((card, index) => {
        const isArchived = card.classList.contains('archived-file');
        const showArchived = !card.classList.contains('d-none') || 
                            document.getElementById('toggleArchivedBtn')?.textContent.includes('Cacher');
        const cardText = card.textContent.toLowerCase();
        const matchesSearch = searchTerm === '' || cardText.includes(searchTerm);
        
        if (matchesSearch && (showArchived || !isArchived)) {
            card.style.display = 'block';
            card.style.animation = `slideInUp 0.4s ease-out ${visibleCount * 0.1}s both`;
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Afficher message si aucun résultat
    updateEmptyState(visibleCount === 0 && searchTerm !== '');
}

// Gestion de l'état vide
function updateEmptyState(isEmpty) {
    let emptyState = document.getElementById('empty-state');
    
    if (isEmpty && !emptyState) {
        emptyState = document.createElement('div');
        emptyState.id = 'empty-state';
        emptyState.className = 'col-12 text-center py-5';
        emptyState.innerHTML = `
            <div class="mb-4">
                <i class="fas fa-search text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
            </div>
            <h4 class="text-muted mb-2">Aucun résultat trouvé</h4>
            <p class="text-muted">Essayez de modifier vos critères de recherche</p>
        `;
        document.querySelector('.row.g-4').appendChild(emptyState);
    } else if (!isEmpty && emptyState) {
        emptyState.remove();
    }
}

// Toggle des fichiers archivés
function initializeArchiveToggle() {
    const btn = document.getElementById('toggleArchivedBtn');
    if (btn) {
        btn.addEventListener('click', () => {
            const archivedFiles = document.querySelectorAll('.archived-file');
            const isShowing = btn.textContent.includes('Cacher');
            
            archivedFiles.forEach((el, index) => {
                if (isShowing) {
                    el.classList.add('d-none');
                } else {
                    el.classList.remove('d-none');
                    el.style.animation = `slideInUp 0.4s ease-out ${index * 0.1}s both`;
                }
            });
            
            btn.innerHTML = isShowing 
                ? '<i class="fas fa-eye-slash me-2"></i>Afficher les fichiers archivés'
                : '<i class="fas fa-eye me-2"></i>Cacher les fichiers archivés';
            
            // Réappliquer les filtres
            const searchTerm = document.getElementById('fileSearch')?.value || '';
            setTimeout(() => filterFiles(searchTerm), 100);
        });
    }
}

// Boutons d'action avec SweetAlert2 moderne
function initializeActionButtons() {
    // Boutons d'archivage
    document.querySelectorAll('.archive-btn').forEach(button => {
        button.addEventListener('click', function() {
            Swal.fire({
                title: '<span class="swal-title-modern">Confirmer la suppression</span>',
                html: `
                    <div class="text-start">
                        <p class="mb-2">Êtes-vous sûr de vouloir supprimer ce fichier ?</p>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Le fichier sera archivé et pourra être restauré plus tard.
                        </small>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Oui, supprimer',
                cancelButtonText: '<i class="fas fa-times me-1"></i> Annuler',
                customClass: {
                    popup: 'swal-modern',
                    confirmButton: 'btn btn-modern text-white',
                    cancelButton: 'btn btn-modern border'
                },
                buttonsStyling: false,
                confirmButtonColor: '#fc466b',
                background: 'rgba(255, 255, 255, 0.95)',
                backdropFilter: 'blur(10px)'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                    showLoadingToast('Suppression en cours...', 'danger');
                }
            });
        });
    });

    // Boutons de restauration
    document.querySelectorAll('.restore-btn').forEach(button => {
        button.addEventListener('click', function() {
            Swal.fire({
                title: '<span class="swal-title-modern">Confirmer la restauration</span>',
                html: `
                    <div class="text-start">
                        <p class="mb-2">Êtes-vous sûr de vouloir restaurer ce fichier ?</p>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Le fichier sera remis à sa place originale.
                        </small>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-undo me-1"></i> Oui, restaurer',
                cancelButtonText: '<i class="fas fa-times me-1"></i> Annuler',
                customClass: {
                    popup: 'swal-modern',
                    confirmButton: 'btn btn-modern text-white',
                    cancelButton: 'btn btn-modern border'
                },
                buttonsStyling: false,
                confirmButtonColor: '#11998e',
                background: 'rgba(255, 255, 255, 0.95)',
                backdropFilter: 'blur(10px)'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.closest('form').submit();
                    showLoadingToast('Restauration en cours...', 'success');
                }
            });
        });
    });
}

// Toast de chargement moderne
function showLoadingToast(message, type) {
    Swal.fire({
        title: message,
        html: '<div class="spinner-border text-primary"></div>',
        showConfirmButton: false,
        allowOutsideClick: false,
        customClass: {
            popup: 'swal-modern'
        },
        background: 'rgba(255, 255, 255, 0.95)',
        backdropFilter: 'blur(10px)'
    });
}

// Fonctions PDF
function changePdf(fileId) {
    document.querySelectorAll('.pdf-container').forEach(container => {
        container.classList.add('d-none');
        container.classList.remove('d-block');
    });
    
    const selectedContainer = document.getElementById('pdf-container-' + fileId);
    if (selectedContainer) {
        selectedContainer.classList.remove('d-none');
        selectedContainer.classList.add('d-block');
        currentFileId = fileId;
    }
}

function downloadCurrentPdf() {
    if (currentFileId) {
        const container = document.getElementById('pdf-container-' + currentFileId);
        const downloadUrl = container.dataset.downloadUrl;
        window.location.href = downloadUrl;
        
        // Toast de confirmation
        Swal.fire({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            title: 'Téléchargement initié',
            icon: 'success',
            customClass: {
                popup: 'swal-modern'
            }
        });
    }
}

function printCurrentPdf() {
    if (currentFileId) {
        const container = document.getElementById('pdf-container-' + currentFileId);
        const viewUrl = container.dataset.viewUrl;
        
        const printWindow = window.open(viewUrl);
        printWindow.onload = function() {
            printWindow.print();
        };
    }
}
</script>
@endsection