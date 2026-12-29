@extends('andu.secure.layout')

@section('title', 'Fiche utilisateur')

@section('content')

<div class="page-heading">

    <h1>Fiche utilisateur</h1>

    <a href="{{ route('utilisateurs.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>
        Retour

    </a>

</div>

<div class="panel">

    <div class="detail-identity">

        <span class="detail-avatar">
            <i class="bi bi-person"></i>
        </span>

        <div>

            <h2>{{ $utilisateur->name }}</h2>

            <span class="text-secondary">
                {{ $utilisateur->email }}
            </span>

        </div>

    </div>

    <h3 class="detail-title">Informations du compte</h3>

    <dl class="detail-grid">

        <div>
            <dt>Nom complet</dt>
            <dd>{{ $utilisateur->name }}</dd>
        </div>

        <div>
            <dt>Adresse e-mail</dt>
            <dd>{{ $utilisateur->email }}</dd>
        </div>

        <div>
            <dt>Statut</dt>
            <dd>
                {{ $utilisateur->is_active ? 'Actif' : 'Inactif' }}
            </dd>
        </div>

        <div>
            <dt>Rôle</dt>
            <dd>
                {{ $utilisateur->getRoleNames()->implode(', ') }}
            </dd>
        </div>

        <div>
            <dt>Date de création</dt>
            <dd>
                {{ $utilisateur->created_at?->format('d/m/Y H:i') }}
            </dd>
        </div>

    </dl>

    <h3 class="detail-title">Permissions</h3>

    <div class="d-flex flex-wrap gap-2">

        @foreach($utilisateur->getAllPermissions() as $permission)

            <span class="badge bg-primary">
                {{ $permission->name }}
            </span>

        @endforeach

    </div>

</div>

@endsection