@extends('andu.secure.layout')

@section('title', 'Formulaire région')

@section('content')

<div class="page-heading">

    <h1>

        {{ $region->exists
            ? 'Modifier la région'
            : 'Nouvelle région' }}

    </h1>

</div>

<form method="POST"
      class="panel entry-form"
      action="{{ $region->exists
          ? route('regions.update', $region)
          : route('regions.store') }}">

    @csrf

    @if($region->exists)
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

        <h2>Informations de la région</h2>

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">Nom de la région *</label>

                <input type="text"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $region->nom) }}"
                       placeholder="Exemple : Dakar"
                       required>

            </div>

            <div class="col-md-6">

                <label class="form-label">Code administratif</label>

                <input type="text"
                       name="code"
                       class="form-control"
                       value="{{ old('code', $region->code) }}"
                       placeholder="Facultatif">

            </div>

        </div>

    </div>

    <div class="form-actions">

        <a href="{{ route('regions.index') }}"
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