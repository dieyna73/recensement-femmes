@extends('andu.secure.layout')

@section('title', 'Tableau de bord')

@section('content')

<div class="hero">

    <div>

        <span class="hero-caption">
            TABLEAU DE BORD
        </span>

        <h1>
            Bienvenue {{ auth()->user()->name }}
        </h1>

        <p>
            Union, solidarité et engagement des femmes.
        </p>

    </div>

    <div class="hero-art">
        <i class="bi bi-people-fill"></i>
    </div>

</div>

<div class="kpi-grid">

    @can('utilisateurs.gerer')

        <div class="kpi blue">

            <span class="kpi-icon">
                <i class="bi bi-people-fill"></i>
            </span>

            <div>
                <small>Utilisateurs</small>
                <strong>{{ $totalUtilisateurs }}</strong>
            </div>

        </div>

        <div class="kpi green">

            <span class="kpi-icon">
                <i class="bi bi-person-check"></i>
            </span>

            <div>
                <small>Comptes actifs</small>
                <strong>{{ $utilisateursActifs }}</strong>
            </div>

        </div>

        <div class="kpi gold">

            <span class="kpi-icon">
                <i class="bi bi-person-x"></i>
            </span>

            <div>
                <small>Comptes inactifs</small>
                <strong>{{ $utilisateursInactifs }}</strong>
            </div>

        </div>

    @endcan

    @can('roles.gerer')

        <div class="kpi teal">

            <span class="kpi-icon">
                <i class="bi bi-shield-lock"></i>
            </span>

            <div>
                <small>Rôles</small>
                <strong>{{ $totalRoles }}</strong>
            </div>

        </div>

    @endcan

</div>

<div class="panel">

    <h2>Mon compte</h2>

    <hr>

    <p>
        <strong>Nom :</strong>
        {{ auth()->user()->name }}
    </p>

    <p>
        <strong>Adresse e-mail :</strong>
        {{ auth()->user()->email }}
    </p>

    <p>
        <strong>Statut :</strong>
        <span class="badge bg-success">Actif</span>
    </p>

    <p>
        <strong>Rôle :</strong>

        @foreach(auth()->user()->getRoleNames() as $role)
            <span class="badge bg-primary">
                {{ ucfirst(str_replace('-', ' ', $role)) }}
            </span>
        @endforeach

    </p>

</div>

@endsection