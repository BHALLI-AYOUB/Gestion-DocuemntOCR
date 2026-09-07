<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#142e38">
    <title>@yield('title', 'Espace de travail') · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/alf-sahel-mark.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('vite')
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/management.css') }}">
</head>
<body class="management @guest guest-layout @endguest">
<a class="skip-link" href="#main-content">Aller au contenu</a>
<div id="app">
    <header class="workspace-header">
        <a class="brand-lockup" href="{{ auth()->check() ? route('home') : route('login') }}" aria-label="{{ config('app.name') }} — Accueil">
            <img src="{{ asset('images/alf-sahel-mark.svg') }}" width="42" height="42" alt="">
            <span>ALF SAHEL <small>MANAGEMENT</small></span>
        </a>
        @auth
            <nav class="desktop-navigation" aria-label="Navigation principale">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Vue d’ensemble</a>
                <a class="{{ request()->routeIs('files.*') ? 'active' : '' }}" href="{{ route('files.index') }}">Documents</a>
                <a class="{{ request()->routeIs('demandes.*') ? 'active' : '' }}" href="{{ route('demandes.index') }}">Mes demandes</a>
            </nav>
            <div class="header-actions">
                <div class="dropdown">
                    <button class="profile-trigger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar-initials">{{ mb_substr(auth()->user()->prénom ?? '', 0, 1) }}{{ mb_substr(auth()->user()->nom ?? '', 0, 1) }}</span>
                        <span class="profile-trigger-name">{{ auth()->user()->prénom }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('home') }}#mon-profil">Mon profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form action="{{ route('logout') }}" method="POST">@csrf<button class="dropdown-item text-danger" type="submit">Se déconnecter</button></form></li>
                    </ul>
                </div>
                <button class="menu-trigger" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Ouvrir le menu"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
            </div>
        @else
            <span class="header-caption"><span class="status-dot"></span> Espace collaborateur</span>
        @endauth
    </header>
    @auth
        <aside class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="navigationTitle">
            <div class="offcanvas-header"><h2 class="h6 mb-0" id="navigationTitle">{{ config('app.name') }}</h2><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fermer"></button></div>
            <div class="offcanvas-body">
                <p class="eyebrow">Votre espace de travail</p>
                <nav class="workspace-menu" aria-label="Tous les modules">
                    <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Vue d’ensemble</a>
                    <a href="{{ route('files.index') }}"><i class="fa-regular fa-folder-open"></i> Gestion documentaire</a>
                    <a href="{{ route('demandes.index') }}"><i class="fa-regular fa-calendar"></i> Demandes de congé</a>
                    <a href="{{ route('absence.index') }}"><i class="fa-regular fa-clock"></i> Permissions d’absence</a>
                    <a href="{{ route('notedefrais.index') }}"><i class="fa-solid fa-receipt"></i> Notes de frais</a>
                    @if(auth()->user()->isRH())
                        <a href="{{ route('annuaire.index') }}"><i class="fa-solid fa-users"></i> Annuaire des équipes</a>
                        <a href="{{ route('absenceDec.index') }}"><i class="fa-solid fa-user-check"></i> Suivi des présences</a>
                    @endif
                </nav>
            </div>
        </aside>
    @endauth
    <main id="main-content" class="workspace-main">
        @if($errors->any() || session('error'))
            <div class="container pt-3"><div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach{{ session('error') }}</div></div>
        @endif
        @if(session('succes') || session('success') || session('status'))
            <div class="container pt-3"><div class="alert alert-success" role="status">{{ session('succes') ?? session('success') ?? session('status') }}</div></div>
        @endif
        @yield('content')
    </main>
    <footer class="workspace-footer"><span>© {{ now()->year }} {{ config('app.name') }}</span><span>Vos équipes. Vos documents. Un seul espace.</span></footer>
</div>
@stack('scripts')
</body>
</html>
