<aside class="sidebar" id="sidebar">

    <a href="{{ route('dashboard') }}" class="brand-link">
        @include('andu.partials.brand')
    </a>

    <nav>

        {{-- VUE D'ENSEMBLE --}}

        <span class="nav-heading">VUE D'ENSEMBLE</span>

        @can('dashboard.consulter')

            <a href="{{ route('dashboard') }}"
               @class([
                   'nav-item',
                   'active' => request()->routeIs('dashboard')
               ])>

                <i class="bi bi-grid-1x2-fill"></i>
                Tableau de bord

            </a>

        @endcan


        {{-- RECENSEMENT --}}

        @if(Route::has('femmes.index') && Route::has('femmes.create'))

            @canany(['create', 'viewAny'], \App\Models\Femme::class)

                <span class="nav-heading">RECENSEMENT</span>

                @can('create', \App\Models\Femme::class)

                    <a href="{{ route('femmes.create') }}"

                       @class([
                           'nav-item',
                           'active' => request()->routeIs('femmes.create')
                       ])>

                        <i class="bi bi-person-plus"></i>

                        Nouveau recensement

                    </a>

                @else

                    @if(auth()->user()->hasRole('agent-recenseur')
                        && auth()->user()->can('femmes.creer'))

                        <span class="nav-item opacity-50"
                              title="Une affectation territoriale est nécessaire">

                            <i class="bi bi-person-plus"></i>

                            Nouveau recensement

                        </span>

                    @endif

                @endcan

                @can('viewAny', \App\Models\Femme::class)

                    <a href="{{ route('femmes.index') }}"

                       @class([
                           'nav-item',
                           'active' => request()->routeIs(
                               'femmes.index',
                               'femmes.show',
                               'femmes.edit'
                           )
                       ])>

                        <i class="bi bi-people"></i>

                        Femmes recensées

                    </a>

                @endcan

            @endcanany

        @endif


        {{-- TERRITOIRES --}}

        @can('territoires.gerer')

            <span class="nav-heading">TERRITOIRES</span>

            @php

                $menusTerritoires = [

                    [
                        'label' => 'Régions',
                        'icon' => 'geo-alt',
                        'route' => 'regions.index',
                        'pattern' => 'regions.*',
                    ],

                    [
                        'label' => 'Départements',
                        'icon' => 'buildings',
                        'route' => 'departements.index',
                        'pattern' => 'departements.*',
                    ],

                    [
                        'label' => 'Arrondissements',
                        'icon' => 'diagram-3',
                        'route' => 'arrondissements.index',
                        'pattern' => 'arrondissements.*',
                    ],

                    [
                        'label' => 'Communes',
                        'icon' => 'houses',
                        'route' => 'communes.index',
                        'pattern' => 'communes.*',
                    ],

                    [
                        'label' => 'Quartiers et villages',
                        'icon' => 'house-door',
                        'route' => 'quartiers.index',
                        'pattern' => 'quartiers.*',
                    ],

                ];

            @endphp

            @foreach($menusTerritoires as $menu)

                @if(Route::has($menu['route']))

                    <a href="{{ route($menu['route']) }}"

                       @class([
                           'nav-item',
                           'active' => request()->routeIs($menu['pattern'])
                       ])>

                        <i class="bi bi-{{ $menu['icon'] }}"></i>

                        {{ $menu['label'] }}

                    </a>

                @else

                    <span class="nav-item opacity-50">

                        <i class="bi bi-{{ $menu['icon'] }}"></i>

                        {{ $menu['label'] }}

                    </span>

                @endif

            @endforeach

        @endcan


        {{-- ADMINISTRATION --}}

        @if(auth()->user()->hasRole('super-administrateur'))

            <span class="nav-heading">ADMINISTRATION</span>

            @can('organisations.gerer')

                <span class="nav-item opacity-50">

                    <i class="bi bi-people-fill"></i>
                    Organisations

                </span>

            @endcan

            @can('utilisateurs.gerer')

                <a href="{{ route('utilisateurs.index') }}"

                   @class([
                       'nav-item',
                       'active' => request()->routeIs(
                           'utilisateurs.*',
                           'affectations.*'
                       )
                   ])>

                    <i class="bi bi-person-gear"></i>

                    Utilisateurs

                </a>

            @endcan

            @can('roles.gerer')

                <span class="nav-item opacity-50">

                    <i class="bi bi-shield-lock"></i>

                    Rôles et permissions

                </span>

            @endcan

        @endif


        {{-- PILOTAGE --}}

        @can('rapports.consulter')

            <span class="nav-heading">PILOTAGE</span>

            <span class="nav-item opacity-50">

                <i class="bi bi-bar-chart"></i>

                Rapports

            </span>

        @endcan


        {{-- MON COMPTE --}}

        <span class="nav-heading">MON COMPTE</span>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="nav-item border-0 bg-transparent w-100">

                <i class="bi bi-box-arrow-right"></i>

                Déconnexion

            </button>

        </form>

    </nav>


    {{-- UTILISATEUR CONNECTÉ --}}

    <div class="side-info">

        <i class="bi bi-shield-check"></i>

        <span>

            {{ auth()->user()->name }}

            @foreach(auth()->user()->getRoleNames() as $role)

                <small class="d-block">

                    {{ ucfirst(str_replace('-', ' ', $role)) }}

                </small>

            @endforeach

        </span>

    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay" hidden></div>