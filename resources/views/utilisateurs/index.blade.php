@extends('andu.secure.layout')

@section('title', 'Gestion des utilisateurs')

@section('content')

<div class="page-heading">

    <div>
        <h1>Gestion des utilisateurs</h1>
        <p>Administration des comptes de la plateforme</p>
    </div>

    <a href="{{ route('utilisateurs.create') }}"
       class="btn btn-primary">

        <i class="bi bi-person-plus me-2"></i>
        Nouvel utilisateur

    </a>

</div>

<div class="panel">

    <form method="GET" class="filter-grid mb-4">

        <div>

            <label class="form-label">Rechercher</label>

            <input type="search"
                   name="q"
                   class="form-control"
                   value="{{ request('q') }}"
                   placeholder="Nom ou adresse e-mail">

        </div>

        <div>

            <button class="btn btn-primary">

                <i class="bi bi-search"></i>
                Rechercher

            </button>

            <a href="{{ route('utilisateurs.index') }}"
               class="btn btn-outline-secondary">

                Réinitialiser

            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Nom complet</th>
                    <th>Adresse e-mail</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($utilisateurs as $utilisateur)

                <tr>

                    <td>

                        <strong>{{ $utilisateur->name }}</strong>

                    </td>

                    <td>{{ $utilisateur->email }}</td>

                    <td>

                        @foreach($utilisateur->getRoleNames() as $role)

                            <span class="badge bg-primary">

                                {{ ucfirst(str_replace('-', ' ', $role)) }}

                            </span>

                        @endforeach

                    </td>

                    <td>

                        @if($utilisateur->is_active)

                            <span class="badge bg-success">Actif</span>

                        @else

                            <span class="badge bg-danger">Inactif</span>

                        @endif

                    </td>

                    <td>

                        <div class="d-flex flex-wrap gap-2">

                            {{-- Consulter --}}

                            <a href="{{ route('utilisateurs.show', $utilisateur) }}"
                               class="btn btn-sm btn-light"
                               title="Consulter">

                                <i class="bi bi-eye"></i>

                            </a>

                            @if(!$utilisateur->hasRole('super-administrateur')
                                && !$utilisateur->is(auth()->user()))

                                {{-- Modifier --}}

                                <a href="{{ route('utilisateurs.edit', $utilisateur) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Modifier">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                {{-- Affectations territoriales --}}

                                @if($utilisateur->hasRole('agent-recenseur')
                                    && Route::has('affectations.index'))

                                    <a href="{{ route('affectations.index', $utilisateur) }}"
                                       class="btn btn-sm btn-outline-success"
                                       title="Gérer les affectations territoriales">

                                        <i class="bi bi-geo-alt me-1"></i>

                                        Affecter

                                    </a>

                                @endif

                                {{-- Activer ou désactiver --}}

                                <form method="POST"
                                      action="{{ route('utilisateurs.statut', $utilisateur) }}"
                                      data-confirm="Confirmer le changement de statut ?">

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden"
                                           name="is_active"
                                           value="{{ $utilisateur->is_active ? 0 : 1 }}">

                                    <button class="btn btn-sm
                                        {{ $utilisateur->is_active
                                            ? 'btn-outline-danger'
                                            : 'btn-outline-success' }}">

                                        {{ $utilisateur->is_active
                                            ? 'Désactiver'
                                            : 'Activer' }}

                                    </button>

                                </form>

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5" class="text-center py-4">

                        Aucun utilisateur trouvé.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-4">

        {{ $utilisateurs->links('pagination::bootstrap-5') }}

    </div>

</div>

@endsection