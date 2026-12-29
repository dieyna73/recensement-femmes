@extends('andu.secure.layout')

@section('title', 'Détails de la région')

@section('content')

<div class="page-heading">

    <div>

        <h1>Région de {{ $region->nom }}</h1>

        <p>Informations territoriales</p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('regions.index') }}"
           class="btn btn-outline-secondary">

            Retour

        </a>

        <a href="{{ route('regions.edit', $region) }}"
           class="btn btn-primary">

            <i class="bi bi-pencil me-1"></i>
            Modifier

        </a>

    </div>

</div>

<div class="panel mb-4">

    <div class="detail-identity">

        <span class="detail-avatar">
            <i class="bi bi-geo-alt"></i>
        </span>

        <div>

            <h2>{{ $region->nom }}</h2>

            <span class="text-secondary">
                Code : {{ $region->code ?? 'Non renseigné' }}
            </span>

        </div>

    </div>

    <dl class="detail-grid mt-4">

        <div>
            <dt>Nom de la région</dt>
            <dd>{{ $region->nom }}</dd>
        </div>

        <div>
            <dt>Nombre de départements</dt>
            <dd>{{ $region->departements->count() }}</dd>
        </div>

    </dl>

</div>

<div class="panel">

    <h2>Départements de {{ $region->nom }}</h2>

    <div class="table-responsive mt-3">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nom du département</th>
                    <th>Code</th>
                </tr>

            </thead>

            <tbody>

                @forelse($region->departements as $departement)

                    <tr>

                        <td>{{ $departement->id }}</td>

                        <td>{{ $departement->nom }}</td>

                        <td>{{ $departement->code ?? '—' }}</td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center">
                            Aucun département enregistré.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection