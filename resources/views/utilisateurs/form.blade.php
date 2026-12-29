@extends('andu.secure.layout')

@section('title', 'Formulaire utilisateur')

@section('content')

<div class="page-heading">

    <h1>
        {{ $utilisateur->exists
            ? 'Modifier un utilisateur'
            : 'Nouvel utilisateur' }}
    </h1>

</div>

<form method="POST"
      class="panel entry-form"
      action="{{ $utilisateur->exists
          ? route('utilisateurs.update', $utilisateur)
          : route('utilisateurs.store') }}">

    @csrf

    @if($utilisateur->exists)
        @method('PUT')
    @endif

    @if($errors->any())

        <div class="alert alert-danger">
            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>
        </div>

    @endif

    <div class="form-section">

        <h2>Informations personnelles</h2>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Nom complet *</label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name', $utilisateur->name) }}"
                       required>

            </div>

            <div class="col-md-6">

                <label class="form-label">Adresse e-mail *</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', $utilisateur->email) }}"
                       required>

            </div>

        </div>

    </div>

    @if(!$utilisateur->exists)

        <div class="form-section">

            <h2>Informations de connexion</h2>

            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">Mot de passe *</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           minlength="8"
                           autocomplete="new-password"
                           required>

                </div>

                <div class="col-md-6">

                    <label class="form-label">
                        Confirmation du mot de passe *
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           autocomplete="new-password"
                           required>

                </div>

            </div>

        </div>

    @endif

    <div class="form-section">

        <h2>Rôle et habilitations</h2>

        <label class="form-label">Rôle *</label>

        <select name="role" class="form-select" required>

            <option value="">Sélectionner un rôle</option>

            @foreach($roles as $role)

                <option value="{{ $role->name }}"
                    @selected(
                        old('role', $utilisateur->getRoleNames()->first())
                        === $role->name
                    )>

                    {{ ucfirst(str_replace('-', ' ', $role->name)) }}

                </option>

            @endforeach

        </select>

        @if(!$utilisateur->exists)

            <div class="alert alert-info mt-3">
                Le compte sera inactif jusqu'à son activation
                par un administrateur.
            </div>

        @endif

    </div>

    <div class="form-actions">

        <a href="{{ route('utilisateurs.index') }}"
           class="btn btn-outline-secondary">

            Annuler

        </a>

        <button type="submit" class="btn btn-primary">

            <i class="bi bi-check-lg me-2"></i>
            Enregistrer

        </button>

    </div>

</form>

@endsection