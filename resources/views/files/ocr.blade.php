@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header avec gradient -->
            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="card-header border-0 bg-gradient-primary text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-20 rounded-circle p-3 me-3">
                                <i class="fas fa-eye text-white fs-4"></i>
                            </div>
                            <div>
                                <h3 class="mb-0 fw-bold">Reconnaissance Optique</h3>
                                <small class="opacity-75">Extraction de texte par OCR</small>
                            </div>
                        </div>
                        
                        <form method="POST" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-light btn-lg px-4 py-2 shadow-sm hover-lift">
                                <i class="fas fa-play me-2"></i>Démarrer l'OCR
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-body p-4">
                    <!-- Messages d'alerte améliorés -->
                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                                <div class="flex-grow-1">
                                    {{ session('success') }}
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-circle text-danger me-3 fs-5"></i>
                                <div class="flex-grow-1">
                                    {{ session('error') }}
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endif

                    <!-- Type de document avec style moderne -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-file-alt text-primary me-2"></i>
                            <h5 class="mb-0 text-dark fw-semibold">Type de document</h5>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fs-6">
                            <i class="fas fa-tag me-1"></i>
                            {{ $documentType ?? 'Non détecté' }}
                        </span>
                    </div>

                    @isset($text)
                        <!-- Statistiques avec cartes modernes -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-chart-bar text-primary me-2"></i>
                                <h5 class="mb-0 text-dark fw-semibold">Statistiques d'analyse</h5>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="stats-card bg-info bg-opacity-10 rounded-3 p-3 text-center">
                                        <i class="fas fa-font text-info fs-4 mb-2"></i>
                                        <div class="fw-bold text-info fs-5">{{ strlen($text) }}</div>
                                        <small class="text-muted">Caractères</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stats-card bg-success bg-opacity-10 rounded-3 p-3 text-center">
                                        <i class="fas fa-spell-check text-success fs-4 mb-2"></i>
                                        <div class="fw-bold text-success fs-5">{{ str_word_count($text) }}</div>
                                        <small class="text-muted">Mots</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stats-card bg-warning bg-opacity-10 rounded-3 p-3 text-center">
                                        <i class="fas fa-list-ol text-warning fs-4 mb-2"></i>
                                        <div class="fw-bold text-warning fs-5">{{ substr_count($text, "\n") }}</div>
                                        <small class="text-muted">Lignes</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Zone de texte avec style amélioré -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-text text-primary me-2"></i>
                                    <h5 class="mb-0 text-dark fw-semibold">Texte extrait</h5>
                                </div>
                                <button class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="copyToClipboard()">
                                    <i class="far fa-copy me-1"></i>Copier
                                </button>
                            </div>
                            
                            <div class="text-container bg-light rounded-3 p-4 position-relative">
                                <div class="copy-indicator position-absolute top-0 end-0 p-2">
                                    <i class="fas fa-copy text-muted opacity-50"></i>
                                </div>
                                <pre id="extracted-text" class="mb-0 text-wrap" style="white-space: pre-wrap; font-family: 'JetBrains Mono', 'Courier New', monospace; line-height: 1.6; color: #2c3e50;">{{ $text }}</pre>
                            </div>
                        </div>

                        <!-- Actions supplémentaires -->
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-outline-secondary btn-sm" onclick="downloadText()">
                                <i class="fas fa-download me-1"></i>Télécharger
                            </button>
                            <button class="btn btn-outline-info btn-sm" onclick="selectAllText()">
                                <i class="fas fa-mouse-pointer me-1"></i>Sélectionner tout
                            </button>
                        </div>
                    @else
                        <!-- État vide avec illustration -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-file-upload text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                            </div>
                            <h5 class="text-muted mb-2">Aucun texte extrait</h5>
                            <p class="text-muted">Cliquez sur "Démarrer l'OCR" pour analyser un document</p>
                        </div>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.stats-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.stats-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.text-container {
    border: 1px solid rgba(0,0,0,0.1);
    transition: border-color 0.3s ease;
    max-height: 400px;
    overflow-y: auto;
}

.text-container:hover {
    border-color: #667eea;
}

.copy-indicator {
    opacity: 0;
    transition: opacity 0.3s ease;
}

.text-container:hover .copy-indicator {
    opacity: 1;
}

/* Scrollbar personnalisé */
.text-container::-webkit-scrollbar {
    width: 8px;
}

.text-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.text-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.text-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Animation pour les alertes */
.alert {
    animation: slideInDown 0.5s ease-out;
}

@keyframes slideInDown {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>

<script>
// Fonction de copie améliorée avec feedback
function copyToClipboard() {
    const text = document.getElementById('extracted-text').innerText;
    
    navigator.clipboard.writeText(text)
        .then(() => {
            // Feedback visuel amélioré
            showToast('Texte copié avec succès !', 'success');
        })
        .catch(err => {
            console.error('Erreur de copie : ', err);
            showToast('Erreur lors de la copie', 'error');
        });
}

// Nouvelle fonction pour télécharger le texte
function downloadText() {
    const text = document.getElementById('extracted-text').innerText;
    const blob = new Blob([text], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'texte_ocr_' + new Date().toISOString().slice(0,10) + '.txt';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
    showToast('Téléchargement initié', 'info');
}

// Sélectionner tout le texte
function selectAllText() {
    const textElement = document.getElementById('extracted-text');
    const range = document.createRange();
    range.selectNodeContents(textElement);
    const selection = window.getSelection();
    selection.removeAllRanges();
    selection.addRange(range);
    showToast('Texte sélectionné', 'info');
}

// Système de toast amélioré
function showToast(message, type = 'info') {
    // Créer le toast
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation' : 'info'}-circle me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    // Ajouter à la page
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        toastContainer.style.zIndex = '1055';
        document.body.appendChild(toastContainer);
    }
    
    toastContainer.appendChild(toast);
    
    // Activer le toast Bootstrap
    const bsToast = new bootstrap.Toast(toast, {
        autohide: true,
        delay: 3000
    });
    bsToast.show();
    
    // Nettoyer après fermeture
    toast.addEventListener('hidden.bs.toast', () => {
        toastContainer.removeChild(toast);
    });
}
</script>
@endsection