@extends('andu.secure.layout')

@section('title', 'Détails du département')

@section('content')

<div class="page-heading">

    <div>

        <h1>{{ $departement->nom }}</h1>

        <p>Région de {{ $departement->region->nom }}</p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('departements.index') }}"
           class="btn btn-outline-secondary">

            Retour

        </a>

        <a href="{{ route('departements.edit', $departement) }}"
           class="btn btn-primary">

            Modifier

        </a>

    </div>

</div>

<div class="panel mb-4">

    <div class="detail-identity">

        <span class="detail-avatar">
            <i class="bi bi-buildings"></i>
        </span>

        <div>

            <h2>{{ $departement->nom }}</h2>

            <span class="text-secondary">
                {{ $departement->region->nom }}
            </span>

        </div>

    </div>

    <dl class="detail-grid mt-4">

        <div>

            <dt>Code administratif</dt>
            <dd>{{ $departement->code ?? 'Non renseigné' }}</dd>

        </div>

        <div>

            <dt>Arrondissements</dt>
            <dd>{{ $departement->arrondissements->count() }}</dd>

        </div>

        <div>

            <dt>Communes</dt>
            <dd>{{ $departement->communes->count() }}</dd>

        </div>

    </dl>

</div>

<div class="panel mb-4">

    <h2>Liste des arrondissements</h2>

    <table class="table mt-3">

        <thead>

            <tr>
                <th>Nom</th>
                <th>Code</th>
            </tr>

        </thead>

        <tbody>

            @forelse($departement->arrondissements as $arrondissement)

                <tr>

                    <td>{{ $arrondissement->nom }}</td>
                    <td>{{ $arrondissement->code ?? '—' }}</td>

                </tr>

            @empty

                <tr>

                    <td colspan="2">
                        Aucun arrondissement enregistré.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="panel">

    <h2>Liste des communes</h2>

    <table class="table mt-3">

        <thead>

            <tr>
                <th>Nom</th>
                <th>Code</th>
            </tr>

        </thead>

        <tbody>

            @forelse($departement->communes as $commune)

                <tr>
                    <td>{{ $commune->nom }}</td>
                    <td>{{ $commune->code ?? '—' }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="2">Aucune commune enregistrée.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection