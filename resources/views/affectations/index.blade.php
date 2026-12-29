@extends('andu.secure.layout')

@section('title', 'Affectations territoriales')

@section('content')

<div class="page-heading">

    <div>

        <h1>Affectations territoriales</h1>

        <p>Agent recenseur : {{ $utilisateur->name }}</p>

    </div>

    <a href="{{ route('utilisateurs.show', $utilisateur) }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Retour

    </a>

</div>

<div class="panel mb-4">

    <div class="detail-identity">

        <span class="detail-avatar">

            <i class="bi bi-person-check"></i>

        </span>

        <div>

            <h2>{{ $utilisateur->name }}</h2>

            <span class="text-secondary">

                {{ $utilisateur->email }}

            </span>

            <div class="mt-2">

                <span class="badge bg-primary">

                    Agent recenseur

                </span>

                <span class="badge
                    {{ $utilisateur->is_active
                        ? 'bg-success'
                        : 'bg-danger' }}">

                    {{ $utilisateur->is_active
                        ? 'Actif'
                        : 'Inactif' }}

                </span>

            </div>

        </div>

    </div>

</div>


{{-- LOCALITÉS DÉJÀ AFFECTÉES --}}

<div class="panel mb-4">

    <div class="panel-head">

        <h2>Localités affectées</h2>

        <span class="badge bg-primary">

            {{ $quartiersAffectes->count() }}

        </span>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Localité</th>
                    <th>Type</th>
                    <th>Commune</th>
                    <th>Département</th>
                    <th>Région</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($quartiersAffectes as $quartier)

                    <tr>

                        <td>

                            <strong>{{ $quartier->nom }}</strong>

                        </td>

                        <td>{{ ucfirst($quartier->type) }}</td>

                        <td>{{ $quartier->commune->nom }}</td>

                        <td>{{ $quartier->commune->departement->nom }}</td>

                        <td>

                            {{ $quartier->commune->departement->region->nom }}

                        </td>

                        <td>

                            <form method="POST"
                                  action="{{ route('affectations.destroy', [$utilisateur, $quartier]) }}"
                                  data-confirm="Retirer cette affectation ?">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-outline-danger">

                                    <i class="bi bi-x-lg"></i>

                                    Retirer

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            Aucune localité affectée à cet agent.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- NOUVELLES AFFECTATIONS --}}

<div class="panel">

    <h2>Ajouter une affectation</h2>

    <form method="GET"
          data-cascade
          class="filter-grid my-4">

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
                    class="form-select"
                    data-parent="region_id">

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

            <label class="form-label">Commune</label>

            <select name="commune_id"
                    class="form-select"
                    data-parent="departement_id">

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

            <label class="form-label">Localité</label>

            <input type="search"
                   name="q"
                   class="form-control"
                   value="{{ request('q') }}"
                   placeholder="Rechercher">

        </div>

        <div>

            <button class="btn btn-primary">

                <i class="bi bi-search"></i> Filtrer

            </button>

            <a href="{{ route('affectations.index', $utilisateur) }}"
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
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($quartiersDisponibles as $quartier)

                    <tr>

                        <td>{{ $quartier->nom }}</td>

                        <td>{{ ucfirst($quartier->type) }}</td>

                        <td>{{ $quartier->commune->nom }}</td>

                        <td>{{ $quartier->commune->departement->nom }}</td>

                        <td>

                            {{ $quartier->commune->departement->region->nom }}

                        </td>

                        <td>

                            <form method="POST"
                                  action="{{ route('affectations.store', $utilisateur) }}">

                                @csrf

                                <input type="hidden"
                                       name="quartier_id"
                                       value="{{ $quartier->id }}">

                                <button class="btn btn-sm btn-success">

                                    <i class="bi bi-plus-lg"></i>
                                    Affecter

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            Aucune localité disponible.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">

        {{ $quartiersDisponibles->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection