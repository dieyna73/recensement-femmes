@extends('andu.secure.layout')

@section('title', 'Détails de la localité')

@section('content')

<div class="page-heading">

    <div>

        <h1>{{ ucfirst($quartier->type) }} : {{ $quartier->nom }}</h1>

        <p>Informations géographiques</p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('quartiers.index') }}"
           class="btn btn-outline-secondary">

            Retour

        </a>

        <a href="{{ route('quartiers.edit', $quartier) }}"
           class="btn btn-primary">

            Modifier

        </a>

    </div>

</div>

<div class="panel">

    <div class="detail-identity">

        <span class="detail-avatar">

            <i class="bi bi-house-door"></i>

        </span>

        <div>

            <h2>{{ $quartier->nom }}</h2>

            <span class="badge bg-primary">

                {{ ucfirst($quartier->type) }}

            </span>

        </div>

    </div>

    <dl class="detail-grid mt-4">

        <div>

            <dt>Région</dt>

            <dd>{{ $quartier->commune->departement->region->nom }}</dd>

        </div>

        <div>

            <dt>Département</dt>

            <dd>{{ $quartier->commune->departement->nom }}</dd>

        </div>

        <div>

            <dt>Arrondissement</dt>

            <dd>
                {{ $quartier->commune->arrondissement?->nom ?? 'Non renseigné' }}
            </dd>

        </div>

        <div>

            <dt>Commune</dt>

            <dd>{{ $quartier->commune->nom }}</dd>

        </div>

        <div>

            <dt>Localité</dt>

            <dd>{{ $quartier->nom }}</dd>

        </div>

        <div>

            <dt>Code administratif</dt>

            <dd>{{ $quartier->code ?? 'Non renseigné' }}</dd>

        </div>

    </dl>

</div>

@endsection