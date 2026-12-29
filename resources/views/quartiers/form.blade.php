@extends('andu.secure.layout')

@section('title', 'Formulaire localité')

@section('content')

<div class="page-heading">

    <h1>

        {{ $quartier->exists
            ? 'Modifier la localité'
            : 'Nouvelle localité' }}

    </h1>

</div>

<form method="POST"
      data-cascade
      class="panel entry-form"
      action="{{ $quartier->exists
          ? route('quartiers.update', $quartier)
          : route('quartiers.store') }}">

    @csrf

    @if($quartier->exists)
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

        <h2>Localisation géographique</h2>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Région *</label>

                <select name="region_id"
                        class="form-select"
                        required>

                    <option value="">Sélectionner une région</option>

                    @foreach($regions as $region)

                        <option value="{{ $region->id }}"

                            @selected(
                                old(
                                    'region_id',
                                    $quartier->commune?->departement?->region_id
                                ) == $region->id
                            )>

                            {{ $region->nom }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">Département *</label>

                <select name="departement_id"
                        data-parent="region_id"
                        class="form-select"
                        required>

                    <option value="">Sélectionner un département</option>

                    @foreach($departements as $departement)

                        <option value="{{ $departement->id }}"
                                data-parent-value="{{ $departement->region_id }}"

                            @selected(
                                old(
                                    'departement_id',
                                    $quartier->commune?->departement_id
                                ) == $departement->id
                            )>

                            {{ $departement->nom }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-12">

                <label class="form-label">Commune *</label>

                <select name="commune_id"
                        data-parent="departement_id"
                        class="form-select"
                        required>

                    <option value="">Sélectionner une commune</option>

                    @foreach($communes as $commune)

                        <option value="{{ $commune->id }}"
                                data-parent-value="{{ $commune->departement_id }}"

                            @selected(
                                old('commune_id', $quartier->commune_id)
                                == $commune->id
                            )>

                            {{ $commune->nom }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

    </div>

    <div class="form-section">

        <h2>Informations de la localité</h2>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Type de localité *</label>

                <select name="type"
                        class="form-select"
                        required>

                    <option value="">Sélectionner un type</option>

                    <option value="quartier"
                        @selected(old('type', $quartier->type) === 'quartier')>

                        Quartier

                    </option>

                    <option value="village"
                        @selected(old('type', $quartier->type) === 'village')>

                        Village

                    </option>

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">Nom de la localité *</label>

                <input type="text"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $quartier->nom) }}"
                       required>

            </div>

            <div class="col-md-6">

                <label class="form-label">Code administratif</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $quartier->code) }}"
                       placeholder="Facultatif">

            </div>

        </div>

    </div>

    <div class="form-actions">

        <a href="{{ route('quartiers.index') }}"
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