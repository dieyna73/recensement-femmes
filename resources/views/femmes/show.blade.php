@extends('andu.secure.layout')

@section('title', 'Fiche de recensement')

@section('content')

<div class="page-heading">

    <div>

        <h1>{{ $femme->prenom }} {{ $femme->nom }}</h1>

        <p>Fiche de recensement n°{{ $femme->id }}</p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('femmes.index') }}"
           class="btn btn-outline-secondary">

            Retour

        </a>

        @can('update', $femme)

            <a href="{{ route('femmes.edit', $femme) }}"
               class="btn btn-primary">

                <i class="bi bi-pencil"></i>

                Modifier

            </a>

        @endcan

    </div>

</div>

<div class="panel mb-4">

    <div class="detail-identity">

        <span class="detail-avatar">

            <i class="bi bi-person"></i>

        </span>

        <div>

            <h2>{{ $femme->prenom }} {{ $femme->nom }}</h2>

            @switch($femme->statut)

                @case('validee')

                    <span class="badge bg-success">Validée</span>

                    @break

                @case('a_verifier')

                    <span class="badge bg-danger">À vérifier</span>

                    @break

                @default

                    <span class="badge bg-warning text-dark">

                        En attente

                    </span>

            @endswitch

        </div>

    </div>

    <h3 class="detail-title">Informations personnelles</h3>

    <dl class="detail-grid">

        <div>

            <dt>Prénom</dt>
            <dd>{{ $femme->prenom }}</dd>

        </div>

        <div>

            <dt>Nom</dt>
            <dd>{{ $femme->nom }}</dd>

        </div>

        <div>

            <dt>Date de naissance</dt>

            <dd>

                {{ $femme->date_naissance?->format('d/m/Y') ?? 'Non renseignée' }}

            </dd>

        </div>

        <div>

            <dt>Profession</dt>

            <dd>{{ $femme->profession ?? 'Non renseignée' }}</dd>

        </div>

    </dl>

</div>

<div class="panel mb-4">

    <h2>Localisation géographique</h2>

    <dl class="detail-grid mt-3">

        <div>

            <dt>Région</dt>

            <dd>{{ $femme->quartier->commune->departement->region->nom }}</dd>

        </div>

        <div>

            <dt>Département</dt>

            <dd>{{ $femme->quartier->commune->departement->nom }}</dd>

        </div>

        <div>

            <dt>Arrondissement</dt>

            <dd>

                {{ $femme->quartier->commune->arrondissement?->nom ?? 'Non renseigné' }}

            </dd>

        </div>

        <div>

            <dt>Commune</dt>

            <dd>{{ $femme->quartier->commune->nom }}</dd>

        </div>

        <div>

            <dt>Quartier ou village</dt>

            <dd>{{ $femme->quartier->nom }}</dd>

        </div>

    </dl>

</div>

<div class="panel">

    <h2>Suivi du recensement</h2>

    <dl class="detail-grid mt-3">

        <div>

            <dt>Agent recenseur</dt>

            <dd>{{ $femme->agent->name }}</dd>

        </div>

        <div>

            <dt>Date d'enregistrement</dt>

            <dd>{{ $femme->created_at->format('d/m/Y H:i') }}</dd>

        </div>

        <div>

            <dt>Validé par</dt>

            <dd>

                {{ $femme->validateur?->name ?? 'Pas encore validée' }}

            </dd>

        </div>

    </dl>

</div>

@can('valider', $femme)

    @if($femme->statut !== 'validee')

        <div class="panel mt-4">

            <h5 class="mb-3">
                <i class="bi bi-shield-check me-2"></i>
                Validation du recensement
            </h5>

            <p class="text-muted">
                Vérifiez les informations avant de valider
                cette fiche individuelle.
            </p>

            <div class="d-flex flex-wrap gap-3">

                <form method="POST"
                      action="{{ route('femmes.statut', $femme) }}"
                      data-confirm="Confirmer la validation ?">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="statut"
                           value="validee">

                    <button class="btn btn-success">
                        <i class="bi bi-check-circle me-2"></i>
                        Valider la fiche
                    </button>

                </form>

                <form method="POST"
                      action="{{ route('femmes.statut', $femme) }}"
                      data-confirm="Retourner cette fiche pour vérification ?">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="statut"
                           value="a_verifier">

                    <button class="btn btn-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        À vérifier
                    </button>

                </form>

            </div>

        </div>

    @endif

@endcan

@if($femme->statut === 'validee')

    <div class="alert alert-success mt-4">

        <h6>
            <i class="bi bi-patch-check-fill me-2"></i>
            Recensement validé
        </h6>

        <p class="mb-1">
            <strong>Validé par :</strong>
            {{ $femme->validateur?->name ?? 'Non renseigné' }}
        </p>

        <p class="mb-0">
            <strong>Date de validation :</strong>
            {{ $femme->validated_at?->format('d/m/Y à H:i') }}
        </p>

    </div>

@endif

@endsection