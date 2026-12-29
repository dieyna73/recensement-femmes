<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Ouvrir le menu" aria-controls="sidebar" aria-expanded="false"><i class="bi bi-list"></i></button>
        <span class="flag" aria-hidden="true"><i></i><i>★</i><i></i></span>
        <div class="top-title"><strong>Sénégal</strong><small>Recensement des femmes</small></div>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="top-date d-none d-md-inline"><i class="bi bi-calendar3 me-1"></i>{{ now()->format('d/m/Y') }}</span>
        <span class="avatar">AJ</span>
        <div class="d-none d-sm-block"><strong class="small">Compte démo</strong><small class="d-block text-secondary">Accès non sécurisé</small></div>
        <form method="POST" action="{{ route('andu.demo.logout') }}">@csrf<button class="btn btn-light" title="Retour à la connexion" aria-label="Retour à la connexion"><i class="bi bi-box-arrow-right"></i></button></form>
    </div>
</header>
