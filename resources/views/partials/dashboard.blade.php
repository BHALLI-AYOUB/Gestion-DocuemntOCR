<section class="dashboard">
    <div class="dashboard-heading">
        <div><span class="eyebrow">VOTRE ESPACE DE TRAVAIL</span><h1>Bonjour, {{ $userInfo->prénom }}.</h1><p>Une vue claire sur vos documents et vos démarches.</p></div>
        <span class="date-chip"><i class="fa-regular fa-calendar me-2"></i>{{ now()->locale('fr')->translatedFormat('l d F Y') }}</span>
    </div>
    <div class="overview-banner">
        <div><span class="eyebrow">{{ config('app.name') }}</span><h2>Tout ce qui compte, à portée de main.</h2><p>Retrouvez les documents de vos départements et suivez vos activités depuis un espace unique.</p></div>
        <a class="btn" href="{{ route('files.index') }}">Ouvrir mes documents <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>
    <div class="metric-grid">
        <article class="metric-card"><div class="metric-top">Documents accessibles <i class="fa-regular fa-file-lines"></i></div><strong>{{ $dashboardStats['documents'] }}</strong><small>Dans vos départements autorisés</small></article>
        <article class="metric-card"><div class="metric-top">Départements <i class="fa-regular fa-folder-open"></i></div><strong>{{ $dashboardStats['departments'] }}</strong><small>Votre périmètre de travail</small></article>
        <article class="metric-card"><div class="metric-top">Mes demandes en cours <i class="fa-regular fa-clock"></i></div><strong>{{ $dashboardStats['pending'] }}</strong><small>En attente de traitement</small></article>
        <article class="metric-card"><div class="metric-top">Solde de congé <i class="fa-regular fa-calendar-check"></i></div><strong>{{ number_format($userInfo->solde_conge, 1, ',', ' ') }} <small>jours</small></strong><small>Votre solde disponible</small></article>
    </div>
    <div class="section-heading"><h2>Que souhaitez-vous faire ?</h2><span>Vos raccourcis du quotidien</span></div>
    <div class="quick-grid">
        @foreach([
            ['files.index', 'folder-open', 'Mes documents', 'Classer, consulter et rechercher'],
            ['demandes.index', 'calendar', 'Demandes de congé', 'Préparer et suivre mes congés'],
            ['notedefrais.index', 'receipt', 'Notes de frais', 'Retrouver mes dépenses professionnelles'],
        ] as [$target, $icon, $label, $description])
            <a class="quick-card" href="{{ route($target) }}"><span class="quick-icon"><i class="fa-solid fa-{{ $icon }}"></i></span><div><h3>{{ $label }}</h3><p>{{ $description }}</p></div><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
        @endforeach
    </div>
    <div class="recent-panel">
        <div class="section-heading"><h2>Documents récents</h2><span>Derniers ajouts à votre espace</span></div>
        @forelse($recentFiles as $recentFile)
            <a class="recent-item" href="{{ route('files.show', $recentFile) }}"><i class="fa-regular fa-file-lines"></i><span>{{ $recentFile->original_name }}<small>{{ str_replace('_', ' ', $recentFile->department) }} · {{ $recentFile->type }}</small></span><time datetime="{{ $recentFile->created_at->toDateString() }}">{{ $recentFile->created_at->format('d/m/Y') }}</time></a>
        @empty
            <p class="empty-state mb-0">Votre espace est prêt. Les documents ajoutés à vos départements apparaîtront ici.</p>
        @endforelse
    </div>
</section>
