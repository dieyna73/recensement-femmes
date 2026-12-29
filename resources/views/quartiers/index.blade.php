@extends('andu.secure.layout')

@section('title', 'Quartiers et villages')

@section('content')

<div class="page-heading">

    <div>

        <h1>Quartiers et villages</h1>

        <p>Gestion des localités du Sénégal</p>

    </div>

    <a href="{{ route('quartiers.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-lg me-2"></i>
        Nouvelle localité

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
                   placeholder="Nom du quartier ou village">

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

            <label class="form-label">Commune</label>

            <select name="commune_id"
                    data-parent="departement_id"
                    class="form-select">

                <option value="">Toutes les communes</option>

                @foreach($communes as $commune)

                    <option value="{{ $commune->id }}"
                            data-parent-value="{{ $commune->departement_id }}"
                            @selected(request('commune_id') == $commune->id)>

                        {{ $commune->nom }}

                    </option>

                @endforeach

            </select>

        </div>

        <div>

            <label class="form-label">Type de localité</label>

            <select name="type" class="form-select">

                <option value="">Tous</option>

                <option value="quartier"
                    @selected(request('type') === 'quartier')>

                    Quartier

                </option>

                <option value="village"
                    @selected(request('type') === 'village')>

                    Village

                </option>

            </select>

        </div>

        <div>

            <button class="btn btn-primary">

                <i class="bi bi-search"></i> Filtrer

            </button>

            <a href="{{ route('quartiers.index') }}"
               class="btn btn-outline-secondary">

                Réinitialiser

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Localité</th>
                    <th>Type</th>
                    <th>Commune</th>
                    <th>Département</th>
                    <th>Région</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($quartiers as $quartier)

                <tr>

                    <td>

                        <strong>{{ $quartier->nom }}</strong>

                    </td>

                    <td>

                        @if($quartier->type === 'quartier')

                            <span class="badge bg-primary">
                                Quartier
                            </span>

                        @else

                            <span class="badge bg-success">
                                Village
                            </span>

                        @endif

                    </td>

                    <td>{{ $quartier->commune->nom }}</td>

                    <td>{{ $quartier->commune->departement->nom }}</td>

                    <td>{{ $quartier->commune->departement->region->nom }}</td>

                    <td>

                        <div class="d-flex gap-2">

                            <a href="{{ route('quartiers.show', $quartier) }}"
                               class="btn btn-sm btn-light"
                               title="Consulter">

                                <i class="bi bi-eye"></i>

                            </a>

                            <a href="{{ route('quartiers.edit', $quartier) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="Modifier">

                                <i class="bi bi-pencil"></i>

                            </a>

                            <form method="POST"
                                  action="{{ route('quartiers.destroy', $quartier) }}"
                                  data-confirm="Confirmer la suppression ?">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger"
                                        title="Supprimer">

                                    <i class="bi bi-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center py-4">

                        Aucun quartier ou village enregistré.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $quartiers->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection