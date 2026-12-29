<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recensement national des femmes | Tableau de bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-mark"><i class="bi bi-person-heart"></i></div>
            <div><strong>Recensement</strong><span>des Femmes</span></div>
        </div>
        <p class="brand-caption">Agir ensemble pour une société plus inclusive</p>
        <nav class="side-nav">
            <a class="active" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i> Tableau de bord</a>
            <a href="#"><i class="bi bi-clipboard2-plus"></i> Recensement <i class="bi bi-chevron-down ms-auto"></i></a>
            <a href="#"><i class="bi bi-people"></i> Femmes recensées</a>
            <div class="nav-separator"></div>
            <a href="#"><i class="bi bi-geo-alt"></i> Régions</a>
            <a href="#"><i class="bi bi-building"></i> Départements</a>
            <a href="#"><i class="bi bi-diagram-3"></i> Arrondissements</a>
            <a href="#"><i class="bi bi-houses"></i> Communes</a>
            <a href="#"><i class="bi bi-house-door"></i> Quartiers / Villages</a>
            <div class="nav-separator"></div>
            <a href="#"><i class="bi bi-bar-chart-line"></i> Rapports</a>
            <a href="#"><i class="bi bi-person-gear"></i> Utilisateurs</a>
            <a href="#"><i class="bi bi-gear"></i> Paramètres</a>
        </nav>
        <div class="sidebar-note"><i class="bi bi-shield-check"></i><span>Plateforme nationale<br><b>Données sécurisées</b></span></div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <button class="btn btn-light d-lg-none" id="sidebarToggle" aria-label="Ouvrir le menu"><i class="bi bi-list"></i></button>
            <div class="institution">
                <div class="flag" aria-label="Drapeau du Sénégal"><span></span><span></span><span></span></div>
                <div><b>République du Sénégal</b><small>Un Peuple – Un But – Une Foi</small></div>
                <div class="institution-divider"></div>
                <div><b>Recensement national</b><small>des femmes du Sénégal</small></div>
            </div>
            <div class="top-actions">
                <span class="date-label"><i class="bi bi-calendar3"></i> {{ now()->translatedFormat('l d F Y') }}</span>
                <button class="icon-button" aria-label="Notifications"><i class="bi bi-bell"></i><em>3</em></button>
                <div class="user-chip"><div class="avatar">DS</div><div><b>{{ auth()->user()->name ?? 'Administrateur' }}</b><small>Administrateur</small></div></div>
            </div>
        </header>

        <div class="page-wrap">
            <section class="hero-banner">
                <div class="hero-content">
                    <span class="eyebrow">DONNÉES • TERRITOIRES • INCLUSION</span>
                    <h1>Recensement National des Femmes du Sénégal</h1>
                    <p>Des données fiables pour mieux comprendre, accompagner et valoriser les femmes.</p>
                </div>
                <div class="hero-wave"></div>
            </section>

            <section class="kpi-grid">
                <article class="kpi-card kpi-blue"><div class="kpi-icon"><i class="bi bi-people-fill"></i></div><div><span>Femmes recensées</span><strong>1 245 320</strong><small><i class="bi bi-arrow-up-right"></i> +6,8 % ce mois</small></div></article>
                <article class="kpi-card kpi-cyan"><div class="kpi-icon"><i class="bi bi-geo-alt-fill"></i></div><div><span>Régions couvertes</span><strong>14 / 14</strong><small><i class="bi bi-check-circle"></i> Couverture nationale</small></div></article>
                <article class="kpi-card kpi-orange"><div class="kpi-icon"><i class="bi bi-buildings-fill"></i></div><div><span>Départements</span><strong>46</strong><small><i class="bi bi-arrow-up-right"></i> Territoires suivis</small></div></article>
                <article class="kpi-card kpi-green"><div class="kpi-icon"><i class="bi bi-house-heart-fill"></i></div><div><span>Communes</span><strong>557</strong><small><i class="bi bi-arrow-up-right"></i> Suivi territorial</small></div></article>
            </section>

            <section class="dashboard-grid">
                <article class="panel region-panel">
                    <div class="panel-heading"><div><span class="panel-kicker">VUE NATIONALE</span><h2><i class="bi bi-bar-chart-steps"></i> Répartition par région</h2></div><button class="btn btn-sm btn-outline-primary">Voir le rapport</button></div>
                    <div class="region-content">
                        <div class="senegal-visual"><div class="senegal-shape"><i class="bi bi-geo-alt-fill"></i><b>SÉNÉGAL</b><small>14 régions</small></div></div>
                        <div class="region-list">
                            @foreach([['Dakar','18,7%','18'],['Tambacounda','12,6%','12'],['Kaolack','10,1%','10'],['Thiès','9,9%','9'],['Diourbel','9,8%','9'],['Fatick','7,5%','7']] as $r)
                            <div class="region-row"><span>{{ $r[0] }}</span><b>{{ $r[1] }}</b><div class="mini-track"><i style="width:{{ $r[2] }}%"></i></div></div>
                            @endforeach
                            <small class="text-muted">Exemple de répartition — à connecter aux données réelles.</small>
                        </div>
                    </div>
                </article>

                <article class="panel">
                    <div class="panel-heading"><div><span class="panel-kicker">QUALITÉ DES DONNÉES</span><h2><i class="bi bi-pie-chart-fill"></i> Statut des fiches</h2></div></div>
                    <div class="chart-box"><canvas id="statusChart" aria-label="Répartition du statut des fiches"></canvas></div>
                    <div class="legend-list"><span><i class="dot dot-blue"></i> Validées <b>92,5 %</b></span><span><i class="dot dot-orange"></i> En attente <b>5,2 %</b></span><span><i class="dot dot-gray"></i> À vérifier <b>2,3 %</b></span></div>
                </article>

                <article class="panel">
                    <div class="panel-heading"><div><span class="panel-kicker">TENDANCE</span><h2><i class="bi bi-graph-up-arrow"></i> Évolution mensuelle</h2></div><select class="form-select form-select-sm period-select"><option>2026</option><option>2025</option></select></div>
                    <div class="chart-box"><canvas id="trendChart" aria-label="Évolution mensuelle des inscriptions"></canvas></div>
                </article>

                <article class="panel age-panel">
                    <div class="panel-heading"><div><span class="panel-kicker">PROFIL DES PERSONNES RECENSÉES</span><h2><i class="bi bi-people-fill"></i> Répartition par tranche d'âge</h2></div></div>
                    <div class="chart-box age-chart"><canvas id="ageChart" aria-label="Répartition par tranche d'âge"></canvas></div>
                </article>

                <article class="panel top-panel">
                    <div class="panel-heading"><div><span class="panel-kicker">COUVERTURE TERRITORIALE</span><h2><i class="bi bi-trophy-fill"></i> Régions les plus actives</h2></div></div>
                    @foreach([['Dakar','18,7%',94],['Tambacounda','12,6%',72],['Kaolack','10,1%',60],['Thiès','9,9%',58],['Diourbel','9,8%',56]] as $index=>$item)
                    <div class="ranking-row"><b>{{ $index+1 }}</b><span>{{ $item[0] }}</span><div class="ranking-track"><i style="width:{{ $item[2] }}%"></i></div><strong>{{ $item[1] }}</strong></div>
                    @endforeach
                </article>

                <article class="panel registrations-panel">
                    <div class="panel-heading"><div><span class="panel-kicker">ACTIVITÉ RÉCENTE</span><h2><i class="bi bi-clock-history"></i> Dernières inscriptions</h2></div><a href="#" class="small-link">Tout voir <i class="bi bi-arrow-right"></i></a></div>
                    <div class="table-responsive">
                        <table class="table align-middle registration-table">
                            <thead><tr><th>Nom et prénom</th><th>Région</th><th>Commune</th><th>Date</th><th>Statut</th></tr></thead>
                            <tbody>
                                @foreach([['Mariama Diop','Dakar','Parcelles Assainies','29/12/2026','Validée'],['Awa Ndiaye','Thiès','Mbour','29/12/2026','En attente'],['Fatou Beye','Kaolack','Kaolack','28/12/2026','Validée'],['Sokhna Diallo','Ziguinchor','Ziguinchor','28/12/2026','À vérifier']] as $person)
                                <tr><td><span class="person-avatar">{{ mb_substr($person[0],0,1) }}</span><b>{{ $person[0] }}</b></td><td>{{ $person[1] }}</td><td>{{ $person[2] }}</td><td>{{ $person[3] }}</td><td><span class="status-pill {{ $person[4] === 'Validée' ? 'is-valid' : ($person[4] === 'En attente' ? 'is-pending' : 'is-check') }}">{{ $person[4] }}</span></td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </article>
            </section>
            <footer class="page-footer">© {{ date('Y') }} — Plateforme de recensement des femmes du Sénégal <span>Interface de démonstration</span></footer>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>
