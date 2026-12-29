@extends('andu.secure.layout')

@section('title', 'Détails arrondissement')

@section('content')

<div class="page-heading">

    <div>

        <h1>{{ $arrondissement->nom }}</h1>

        <p>
            {{ $arrondissement->departement->region->nom }}
            /
            {{ $arrondissement->departement->nom }}
        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('arrondissements.index') }}"
           class="btn btn-outline-secondary">

            Retour

        </a>

        <a href="{{ route('arrondissements.edit', $arrondissement) }}"
           class="btn btn-primary">

            Modifier

        </a>

    </div>

</div>

<div class="panel mb-4">

    <div class="detail-identity">

        <span class="detail-avatar">
            <i class="bi bi-diagram-3"></i>
        </span>

        <div>
            <h2>{{ $arrondissement->nom }}</h2>
            <small>Fiche territoriale</small>
        </div>

    </div>

    <dl class="detail-grid mt-4">

        <div>
            <dt>Région</dt>
            <dd>{{ $arrondissement->departement->region->nom }}</dd>
        </div>

        <div>
            <dt>Département</dt>
            <dd>{{ $arrondissement->departement->nom }}</dd>
        </div>

        <div>
            <dt>Code administratif</dt>
            <dd>{{ $arrondissement->code ?? 'Non renseigné' }}</dd>
        </div>

    </dl>

</div>

<div class="panel">

    <h2>Communes rattachées</h2>

    <div class="table-responsive mt-3">

        <table class="table">

            <thead>

                <tr>
                    <th>Nom de la commune</th>
                    <th>Code</th>
                </tr>

            </thead>

            <tbody>

                @forelse($arrondissement->communes as $commune)

                    <tr>

                        <td>{{ $commune->nom }}</td>
                        <td>{{ $commune->code ?? '—' }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="2">
                            Aucune commune enregistrée.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection