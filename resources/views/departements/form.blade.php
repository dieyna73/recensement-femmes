@extends('andu.secure.layout')

@section('title', 'Formulaire département')

@section('content')

<div class="page-heading">

    <h1>

        {{ $departement->exists
            ? 'Modifier le département'
            : 'Nouveau département' }}

    </h1>

</div>

<form method="POST"
      class="panel entry-form"
      action="{{ $departement->exists
          ? route('departements.update', $departement)
          : route('departements.store') }}">

    @csrf

    @if($departement->exists)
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

        <h2>Informations territoriales</h2>

        <div class="row g-3">

            <div class="col-md-12">

                <label class="form-label">Région *</label>

                <select name="region_id"
                        class="form-select"
                        required>

                    <option value="">
                        Sélectionner une région
                    </option>

                    @foreach($regions as $region)

                        <option value="{{ $region->id }}"

                            @selected(
                                old('region_id', $departement->region_id)
                                == $region->id
                            )>

                            {{ $region->nom }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Nom du département *
                </label>

                <input type="text"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $departement->nom) }}"
                       required>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Code administratif
                </label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $departement->code) }}"
                       placeholder="Facultatif">

            </div>

        </div>

    </div>

    <div class="form-actions">

        <a href="{{ route('departements.index') }}"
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