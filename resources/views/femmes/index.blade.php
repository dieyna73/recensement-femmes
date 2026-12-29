@extends('andu.secure.layout')

@section('title', 'Femmes recensées')

@section('content')

<div class="page-heading">

    <div>

        <h1>Femmes recensées</h1>

        <p>Gestion et suivi des fiches de recensement</p>

    </div>

    @can('create', \App\Models\Femme::class)

        <a href="{{ route('femmes.create') }}"
           class="btn btn-primary">

            <i class="bi bi-person-plus me-2"></i>

            Nouveau recensement

        </a>

    @endcan

</div>

<div class="kpi-grid">

    <div class="kpi blue">

        <span class="kpi-icon">

            <i class="bi bi-people-fill"></i>

        </span>

        <div>

            <small>Fiches trouvées</small>

            <strong>{{ $femmes->total() }}</strong>

        </div>

    </div>

</div>

<div class="panel">

    <form method="GET" class="filter-grid mb-4">

        <div>

            <label class="form-label">Rechercher</label>

            <input type="search"
                   name="q"
                   class="form-control"
                   placeholder="Nom ou prénom"
                   value="{{ request('q') }}">

        </div>

        <div>

            <label class="form-label">Statut</label>

            <select name="statut" class="form-select">

                <option value="">Tous les statuts</option>

                <option value="en_attente"
                    @selected(request('statut') === 'en_attente')>

                    En attente

                </option>

                <option value="validee"
                    @selected(request('statut') === 'validee')>

                    Validée

                </option>

                <option value="a_verifier"
                    @selected(request('statut') === 'a_verifier')>

                    À vérifier

                </option>

            </select>

        </div>

        <div>

            <button class="btn btn-primary">
                Filtrer
            </button>

            <a href="{{ route('femmes.index') }}"
               class="btn btn-outline-secondary">

                Réinitialiser

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Nom et prénom</th>
                    <th>Région</th>
                    <th>Commune</th>
                    <th>Localité</th>
                    <th>Agent recenseur</th>
                    <th>Statut</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($femmes as $femme)

                    <tr>

                        <td>

                            <strong>

                                {{ $femme->prenom }} {{ $femme->nom }}

                            </strong>

                        </td>

                        <td>

                            {{ $femme->quartier->commune->departement->region->nom }}

                        </td>

                        <td>{{ $femme->quartier->commune->nom }}</td>

                        <td>{{ $femme->quartier->nom }}</td>

                        <td>{{ $femme->agent->name }}</td>

                        <td>

                            @switch($femme->statut)

                                @case('validee')

                                    <span class="badge bg-success">
                                        Validée
                                    </span>

                                    @break

                                @case('a_verifier')

                                    <span class="badge bg-danger">
                                        À vérifier
                                    </span>

                                    @break

                                @default

                                    <span class="badge bg-warning text-dark">
                                        En attente
                                    </span>

                            @endswitch

                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('femmes.show', $femme) }}"
                                   class="btn btn-sm btn-light"
                                   title="Consulter">

                                    <i class="bi bi-eye"></i>

                                </a>

                                @can('update', $femme)

                                    <a href="{{ route('femmes.edit', $femme) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Modifier">

                                        <i class="bi bi-pencil"></i>

                                    </a>

                                @endcan

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-4">

                            Aucune femme recensée dans votre périmètre autorisé.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $femmes->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection