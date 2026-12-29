@extends('andu.secure.layout')

@section('title', 'Gestion des départements')

@section('content')

<div class="page-heading">

    <div>
        <h1>Gestion des départements</h1>
        <p>Organisation territoriale du Sénégal</p>
    </div>

    <a href="{{ route('departements.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg me-2"></i>
        Nouveau département

    </a>

</div>

@if(session('error'))

    <div class="alert alert-danger">

        {{ session('error') }}

    </div>

@endif

<div class="kpi-grid">

    <div class="kpi blue">

        <span class="kpi-icon">
            <i class="bi bi-buildings"></i>
        </span>

        <div>
            <small>Départements trouvés</small>
            <strong>{{ $departements->total() }}</strong>
        </div>

    </div>

</div>

<div class="panel">

    <form method="GET" class="filter-grid mb-4">

        <div>

            <label class="form-label">
                Rechercher
            </label>

            <input type="search"
                   name="q"
                   class="form-control"
                   placeholder="Nom du département"
                   value="{{ request('q') }}">

        </div>

        <div>

            <label class="form-label">Région</label>

            <select name="region_id" class="form-select">

                <option value="">Toutes les régions</option>

                @foreach($regions as $region)

                    <option value="{{ $region->id }}"
                        @selected(request('region_id') == $region->id)>

                        {{ $region->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <div>

            <button class="btn btn-primary">

                <i class="bi bi-search"></i>
                Filtrer

            </button>

            <a href="{{ route('departements.index') }}"
               class="btn btn-outline-secondary">

                Réinitialiser

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>Code</th>
                    <th>Département</th>
                    <th>Région</th>
                    <th>Arrondissements</th>
                    <th>Communes</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

            @forelse($departements as $departement)

                <tr>

                    <td>{{ $departement->code ?? '—' }}</td>

                    <td>
                        <strong>{{ $departement->nom }}</strong>
                    </td>

                    <td>

                        <span class="badge bg-primary">

                            {{ $departement->region->nom }}

                        </span>

                    </td>

                    <td>{{ $departement->arrondissements_count }}</td>

                    <td>{{ $departement->communes_count }}</td>

                    <td>

                        <div class="d-flex gap-2">

                            <a href="{{ route('departements.show', $departement) }}"
                               class="btn btn-sm btn-light"
                               title="Consulter">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('departements.edit', $departement) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Modifier">

                                <i class="bi bi-pencil"></i>

                            </a>

                            @if($departement->arrondissements_count === 0
                                && $departement->communes_count === 0)

                                <form method="POST"
                                      action="{{ route('departements.destroy', $departement) }}"
                                      data-confirm="Confirmer la suppression ?">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger"
                                            title="Supprimer">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center py-4">

                        Aucun département trouvé.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $departements->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection