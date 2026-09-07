@extends('layouts.app')
@section('title', 'Connexion')
@push('vite')
    @vite('resources/js/login.js')
@endpush
@section('content')
<section class="login-shell">
    <div class="login-story">
        <span class="story-label"><span class="status-dot"></span> LA GESTION, SIMPLEMENT.</span>
        <h1>Le bon document.<br>La bonne équipe.<br><span>Au même endroit.</span></h1>
        <p>Un espace commun pour organiser vos documents, simplifier vos démarches et faire avancer votre quotidien.</p>
        <div class="document-illustration" aria-hidden="true">
            <div class="illustration-label">VOTRE ESPACE, CONNECTÉ</div>
            <div class="illustration-folder"><i class="fa-regular fa-folder-open"></i><span>Documents d’entreprise<small>Organisés par département</small></span><i class="fa-solid fa-check-circle"></i></div>
            <div class="illustration-file"><span class="file-symbol"><i class="fa-regular fa-file-lines"></i></span><span>Tout commence par un document<small>Importer · Reconnaître · Retrouver</small></span><span class="ocr-pill">OCR</span></div>
            <div class="illustration-tags"><span><i class="fa-solid fa-check"></i> Documents centralisés</span><span><i class="fa-solid fa-check"></i> Équipes connectées</span></div>
        </div>
        <div class="story-bottom"><span>01 — ORGANISER</span><span>02 — COLLABORER</span><span>03 — AVANCER</span></div>
    </div>
    <div class="login-form-panel">
        <div class="login-form-inner">
            <span class="eyebrow">BIENVENUE CHEZ ALF SAHEL</span>
            <h2>Heureux de vous<br>retrouver.</h2>
            <p class="text-muted mb-4">Connectez-vous à votre espace de travail.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label" for="matricule">Matricule professionnel</label>
                    <input id="matricule" type="text" class="form-control @error('matricule') is-invalid @enderror" name="matricule" value="{{ old('matricule') }}" required autocomplete="username" placeholder="Saisissez votre matricule" autofocus>
                    @error('matricule')<div class="invalid-feedback">Matricule ou mot de passe incorrect.</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Mot de passe</label>
                    <div class="password-field">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Votre mot de passe">
                        <button type="button" id="toggle-login-password" aria-label="Afficher le mot de passe" aria-pressed="false"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                <div class="form-check my-4"><input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}><label class="form-check-label" for="remember">Se souvenir de moi</label></div>
                <button type="submit" class="btn btn-primary login-submit">Se connecter <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
            </form>
            <div class="login-help"><i class="fa-regular fa-circle-question"></i><p>Besoin d’un accès ?<br><span>Contactez votre administrateur pour obtenir vos identifiants.</span></p></div>
        </div>
        <span class="login-signature">ALF SAHEL MANAGEMENT · ESPACE INTERNE</span>
    </div>
</section>
@endsection
