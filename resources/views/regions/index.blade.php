@extends('andu.secure.layout')

@section('title', 'Gestion des régions')

@section('content')

<div class="page-heading">

    <div>
        <h1>Gestion des régions</h1>

        <p>Organisation territoriale du Sénégal</p>
    </div>

    <a href="{{ route('regions.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg me-2"></i>
        Nouvelle région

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
            <i class="bi bi-geo-alt-fill"></i>
        </span>

        <div>
            <small>Régions trouvées</small>
            <strong>{{ $regions->total() }}</strong>
        </div>

    </div>

</div>

<div class="panel">

    <form method="GET" class="filter-grid mb-4">

        <div>

            <label class="form-label">
                Rechercher une région
            </label>

            <input type="search"
                   name="q"
                   class="form-control"
                   value="{{ request('q') }}"
                   placeholder="Nom de la région">

        </div>

        <div>

            <button class="btn btn-primary">

                <i class="bi bi-search me-1"></i>
                Rechercher

            </button>

            <a href="{{ route('regions.index') }}"
               class="btn btn-outline-secondary">

                Réinitialiser

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Nom de la région</th>
                    <th>Départements</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

            @forelse($regions as $region)

                <tr>

                    <td>{{ $region->id }}</td>

                    <td>{{ $region->code ?? '—' }}</td>

                    <td>
                        <i class="bi bi-geo-alt text-primary me-2"></i>

                        <strong>{{ $region->nom }}</strong>
                    </td>

                    <td>
                        <span class="badge bg-primary">
                            {{ $region->departements_count }}
                        </span>
                    </td>

                    <td>

                        <div class="d-flex gap-2">

                            <a href="{{ route('regions.show', $region) }}"
                               class="btn btn-sm btn-light"
                               title="Consulter">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('regions.edit', $region) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Modifier">

                                <i class="bi bi-pencil"></i>

                            </a>

                            @if($region->departements_count === 0)

                                <form method="POST"
                                      action="{{ route('regions.destroy', $region) }}"
                                      data-confirm="Confirmer la suppression de cette région ?">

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

                    <td colspan="5" class="text-center py-4">
                        Aucune région trouvée.
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $regions->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection