@extends('andu.secure.layout')

@section('title', 'Gestion des arrondissements')

@section('content')

<div class="page-heading">

    <div>
        <h1>Gestion des arrondissements</h1>
        <p>Organisation territoriale du Sénégal</p>
    </div>

    <a href="{{ route('arrondissements.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg me-2"></i>
        Nouvel arrondissement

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
                   placeholder="Nom de l'arrondissement">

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
                    id="departement_id"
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

            <button class="btn btn-primary">

                <i class="bi bi-search"></i> Filtrer

            </button>

            <a href="{{ route('arrondissements.index') }}"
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
                    <th>Arrondissement</th>
                    <th>Département</th>
                    <th>Région</th>
                    <th>Communes</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($arrondissements as $arrondissement)

                <tr>

                    <td>{{ $arrondissement->code ?? '—' }}</td>

                    <td>

                        <strong>{{ $arrondissement->nom }}</strong>

                    </td>

                    <td>{{ $arrondissement->departement->nom }}</td>

                    <td>

                        <span class="badge bg-primary">

                            {{ $arrondissement->departement->region->nom }}

                        </span>

                    </td>

                    <td>{{ $arrondissement->communes_count }}</td>

                    <td>

                        <div class="d-flex gap-2">

                            <a href="{{ route('arrondissements.show', $arrondissement) }}"
                               class="btn btn-sm btn-light"
                               title="Consulter">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('arrondissements.edit', $arrondissement) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Modifier">

                                <i class="bi bi-pencil"></i>

                            </a>

                            @if($arrondissement->communes_count === 0)

                                <form method="POST"
                                      action="{{ route('arrondissements.destroy', $arrondissement) }}"
                                      data-confirm="Confirmer la suppression ?">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">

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

                        Aucun arrondissement enregistré.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $arrondissements->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection