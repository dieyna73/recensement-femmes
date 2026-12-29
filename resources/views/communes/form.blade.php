@extends('andu.secure.layout')

@section('title', 'Formulaire commune')

@section('content')

<div class="page-heading">

    <h1>

        {{ $commune->exists
            ? 'Modifier la commune'
            : 'Nouvelle commune' }}

    </h1>

</div>

<form method="POST"
      data-cascade
      class="panel entry-form"
      action="{{ $commune->exists
          ? route('communes.update', $commune)
          : route('communes.store') }}">

    @csrf

    @if($commune->exists)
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
                        class="form-select"
                        required>

                    <option value="">Sélectionner une région</option>

                    @foreach($regions as $region)

                        <option value="{{ $region->id }}"

                            @selected(
                                old('region_id', $commune->departement?->region_id)
                                == $region->id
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
                                old('departement_id', $commune->departement_id)
                                == $departement->id
                            )>

                            {{ $departement->nom }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-12">

                <label class="form-label">
                    Arrondissement (facultatif)
                </label>

                <select name="arrondissement_id"
                        data-parent="departement_id"
                        class="form-select">

                    <option value="">Non renseigné</option>

                    @foreach($arrondissements as $arrondissement)

                        <option value="{{ $arrondissement->id }}"
                                data-parent-value="{{ $arrondissement->departement_id }}"

                            @selected(
                                old('arrondissement_id', $commune->arrondissement_id)
                                == $arrondissement->id
                            )>

                            {{ $arrondissement->nom }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

    </div>

    <div class="form-section">

        <h2>Informations de la commune</h2>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Nom de la commune *</label>

                <input type="text"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $commune->nom) }}"
                       required>

            </div>

            <div class="col-md-6">

                <label class="form-label">Code administratif</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $commune->code) }}"
                       placeholder="Facultatif">

            </div>

        </div>

    </div>

    <div class="form-actions">

        <a href="{{ route('communes.index') }}"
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