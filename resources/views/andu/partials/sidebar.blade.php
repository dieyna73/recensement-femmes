<aside class="sidebar" id="sidebar">
    <a href="{{ route('andu.demo.dashboard') }}" class="brand-link">@include('andu.partials.brand')</a>
    <nav aria-label="Navigation principale">
        <span class="nav-heading">VUE D’ENSEMBLE</span>
        <a href="{{ route('andu.demo.dashboard') }}" @class(['nav-item','active'=>request()->routeIs('andu.demo.dashboard')])><i class="bi bi-grid-1x2"></i> Tableau de bord</a>
        <span class="nav-heading">MEMBRES</span>
        <a href="{{ route('andu.demo.create','femmes') }}" @class(['nav-item','active'=>request()->routeIs('andu.demo.create') && request()->route('module')==='femmes'])><i class="bi bi-person-plus"></i> Nouveau recensement</a>
        @foreach(['femmes','organisations'] as $m)
            @include('andu.partials.nav-item',['m'=>$m])
        @endforeach
        <span class="nav-heading">TERRITOIRES</span>
        @foreach(['regions','departements','arrondissements','communes','quartiers'] as $m)
            @include('andu.partials.nav-item',['m'=>$m])
        @endforeach
        <span class="nav-heading">PILOTAGE</span>
        <a href="{{ route('andu.demo.reports') }}" @class(['nav-item','active'=>request()->routeIs('andu.demo.reports')])><i class="bi bi-bar-chart"></i> Rapports</a>
        @foreach(['utilisateurs','roles'] as $m)
            @include('andu.partials.nav-item',['m'=>$m])
        @endforeach
    </nav>
    <div class="side-info"><i class="bi bi-info-circle"></i><span>Mode démonstration<br><small>Données 100 % fictives</small></span></div>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay" hidden></div>
