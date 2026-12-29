@extends('andu.secure.layout')

@section('title', 'Détails de la commune')

@section('content')

<div class="page-heading">

    <h1>Commune de {{ $commune->nom }}</h1>

    <div class="d-flex gap-2">

        <a href="{{ route('communes.index') }}"
           class="btn btn-outline-secondary">

            Retour

        </a>

        <a href="{{ route('communes.edit', $commune) }}"
           class="btn btn-primary">

            Modifier

        </a>

    </div>

</div>

<div class="panel mb-4">

    <div class="detail-identity">

        <span class="detail-avatar">

            <i class="bi bi-houses"></i>

        </span>

        <div>

            <h2>{{ $commune->nom }}</h2>

            <small>Fiche territoriale</small>

        </div>

    </div>

    <dl class="detail-grid mt-4">

        <div>
            <dt>Région</dt>
            <dd>{{ $commune->departement->region->nom }}</dd>
        </div>

        <div>
            <dt>Département</dt>
            <dd>{{ $commune->departement->nom }}</dd>
        </div>

        <div>
            <dt>Arrondissement</dt>
            <dd>{{ $commune->arrondissement?->nom ?? 'Non renseigné' }}</dd>
        </div>

        <div>
            <dt>Code</dt>
            <dd>{{ $commune->code ?? 'Non renseigné' }}</dd>
        </div>

        <div>
            <dt>Quartiers et villages</dt>
            <dd>{{ $commune->quartiers->count() }}</dd>
        </div>

    </dl>

</div>

<div class="panel">

    <h2>Quartiers et villages de la commune</h2>

    <div class="table-responsive mt-3">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Code</th>
                </tr>

            </thead>

            <tbody>

                @forelse($commune->quartiers as $quartier)

                    <tr>

                        <td>{{ $quartier->nom }}</td>

                        <td>{{ ucfirst($quartier->type) }}</td>

                        <td>{{ $quartier->code ?? '—' }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3">

                            Aucun quartier ou village enregistré.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection