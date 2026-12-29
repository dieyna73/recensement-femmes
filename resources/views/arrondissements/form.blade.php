@extends('andu.secure.layout')

@section('title', 'Formulaire arrondissement')

@section('content')

<div class="page-heading">

    <h1>

        {{ $arrondissement->exists
            ? 'Modifier un arrondissement'
            : 'Nouvel arrondissement' }}

    </h1>

</div>

<form method="POST"
      data-cascade
      class="panel entry-form"
      action="{{ $arrondissement->exists
          ? route('arrondissements.update', $arrondissement)
          : route('arrondissements.store') }}">

    @csrf

    @if($arrondissement->exists)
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

        <h2>Rattachement territorial</h2>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Région *</label>

                <select name="region_id"
                        id="region_id"
                        class="form-select"
                        required>

                    <option value="">Sélectionner une région</option>

                    @foreach($regions as $region)

                        <option value="{{ $region->id }}"

                            @selected(
                                old(
                                    'region_id',
                                    $arrondissement->departement?->region_id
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
                        id="departement_id"
                        class="form-select"
                        data-parent="region_id"
                        required>

                    <option value="">Sélectionner un département</option>

                    @foreach($departements as $departement)

                        <option value="{{ $departement->id }}"
                                data-parent-value="{{ $departement->region_id }}"

                            @selected(
                                old('departement_id', $arrondissement->departement_id)
                                == $departement->id
                            )>

                            {{ $departement->nom }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

    </div>

    <div class="form-section">

        <h2>Informations de l'arrondissement</h2>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">
                    Nom de l'arrondissement *
                </label>

                <input type="text"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $arrondissement->nom) }}"
                       required>

            </div>

            <div class="col-md-6">

                <label class="form-label">Code administratif</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $arrondissement->code) }}"
                       placeholder="Facultatif">

            </div>

        </div>

    </div>

    <div class="form-actions">

        <a href="{{ route('arrondissements.index') }}"
           class="btn btn-outline-secondary">

            Annuler

        </a>

        <button class="btn btn-primary">

            <i class="bi bi-check-lg me-2"></i>
            Enregistrer

        </button>

    </div>

</form>

@endsection