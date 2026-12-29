@extends('andu.secure.layout')

@section('title', 'Gestion des communes')

@section('content')

<div class="page-heading">

    <div>

        <h1>Gestion des communes</h1>

        <p>Organisation territoriale du Sénégal</p>

    </div>

    <a href="{{ route('communes.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg me-2"></i>
        Nouvelle commune

    </a>

</div>

@if(session('error'))

    <div class="alert alert-danger">
        {{ session('error') }}
    </div>

@endif

<div class="panel">

    <form method="GET"
          class="filter-grid mb-4"
          data-cascade>

        <div>

            <label class="form-label">Rechercher</label>

            <input type="search"
                   name="q"
                   class="form-control"
                   value="{{ request('q') }}"
                   placeholder="Nom de la commune">

        </div>

        <div>

            <label class="form-label">Région</label>

            <select name="region_id"
                    id="region_id"
                    class="form-select">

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

            <label class="form-label">Département</label>

            <select name="departement_id"
                    data-parent="region_id"
                    class="form-select">

                <option value="">Tous les départements</option>

                @foreach($departements as $departement)

                    <option value="{{ $departement->id }}"
                            data-parent-value="{{ $departement->region_id }}"
                            @selected(request('departement_id') == $departement->id)>

                        {{ $departement->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <div>

            <label class="form-label">Arrondissement</label>

            <select name="arrondissement_id"
                    data-parent="departement_id"
                    class="form-select">

                <option value="">Tous les arrondissements</option>

                @foreach($arrondissements as $arrondissement)

                    <option value="{{ $arrondissement->id }}"
                            data-parent-value="{{ $arrondissement->departement_id }}"
                            @selected(request('arrondissement_id') == $arrondissement->id)>

                        {{ $arrondissement->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <div>

            <button class="btn btn-primary">
                Filtrer
            </button>

            <a href="{{ route('communes.index') }}"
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
                    <th>Commune</th>
                    <th>Région</th>
                    <th>Département</th>
                    <th>Arrondissement</th>
                    <th>Quartiers / villages</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($communes as $commune)

                <tr>

                    <td>{{ $commune->code ?? '—' }}</td>

                    <td>
                        <strong>{{ $commune->nom }}</strong>
                    </td>

                    <td>{{ $commune->departement->region->nom }}</td>

                    <td>{{ $commune->departement->nom }}</td>

                    <td>

                        {{ $commune->arrondissement?->nom ?? '—' }}

                    </td>

                    <td>

                        <span class="badge bg-primary">

                            {{ $commune->quartiers_count }}

                        </span>

                    </td>

                    <td>

                        <div class="d-flex gap-2">

                            <a href="{{ route('communes.show', $commune) }}"
                               class="btn btn-sm btn-light"
                               title="Consulter">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('communes.edit', $commune) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Modifier">

                                <i class="bi bi-pencil"></i>

                            </a>

                            @if($commune->quartiers_count === 0)

                                <form method="POST"
                                      action="{{ route('communes.destroy', $commune) }}"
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

                    <td colspan="7" class="text-center py-4">

                        Aucune commune enregistrée.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $communes->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection