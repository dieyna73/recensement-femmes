@extends('andu.secure.layout')

@php
    $edition = $femme->exists;

    $commune = $femme->quartier?->commune;

    $selection = [
        'regions' => old(
            'region_id',
            $commune?->departement?->region_id
        ),
        'departements' => old(
            'departement_id',
            $commune?->departement_id
        ),
        'communes' => old(
            'commune_id',
            $commune?->id
        ),
        'quartiers' => old(
            'quartier_id',
            $femme->quartier_id
        ),
    ];
@endphp

@section('title', $edition
    ? 'Modifier le recensement'
    : 'Nouveau recensement')

@section('content')

<div class="page-heading">

    <div>
        <h1>
            {{ $edition
                ? 'Modifier le recensement'
                : 'Nouveau recensement' }}
        </h1>

        <p>Gestion des fiches individuelles des femmes</p>
    </div>

    <a href="{{ route('femmes.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Retour à la liste

    </a>

</div>

<div class="panel">

        @if(isset($aLocalite) && !$aLocalite)

        <div class="alert alert-warning">

            <i class="bi bi-exclamation-triangle me-2"></i>

            <strong>Aucune localité disponible.</strong>

            @if(auth()->user()->hasRole('super-administrateur'))

                Veuillez enregistrer un quartier ou un village
                dans le module de gestion des territoires.

                <a href="{{ route('quartiers.index') }}"
                class="alert-link">

                    Gérer les quartiers et villages

                </a>

            @else

                Veuillez contacter votre administrateur
                pour obtenir une affectation territoriale.

            @endif

        </div>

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

    <form method="POST"
          id="recensementForm"
          action="{{ $edition
            ? route('femmes.update', $femme)
            : route('femmes.store') }}">

        @csrf

        @if($edition)
            @method('PUT')
        @endif

        {{-- INFORMATIONS PERSONNELLES --}}

        <h5 class="border-start border-4 border-info ps-3 mb-4">
            <i class="bi bi-person me-2"></i>
            Informations personnelles
        </h5>

        <div class="row g-4">

            <div class="col-md-6">

                <label for="prenom" class="form-label">
                    Prénom(s) *
                </label>

                <input type="text"
                       id="prenom"
                       name="prenom"
                       class="form-control"
                       value="{{ old('prenom', $femme->prenom) }}"
                       required>

            </div>

            <div class="col-md-6">

                <label for="nom" class="form-label">
                    Nom *
                </label>

                <input type="text"
                       id="nom"
                       name="nom"
                       class="form-control"
                       value="{{ old('nom', $femme->nom) }}"
                       required>

            </div>

            <div class="col-md-6">

                <label for="date_naissance" class="form-label">
                    Date de naissance
                </label>

                <input type="date"
                       id="date_naissance"
                       name="date_naissance"
                       class="form-control"
                       max="{{ now()->toDateString() }}"
                       value="{{ old(
                           'date_naissance',
                           $femme->date_naissance?->format('Y-m-d')
                       ) }}">

            </div>

            <div class="col-md-6">

                <label for="profession" class="form-label">
                    Profession / Activité
                </label>

                <input type="text"
                       id="profession"
                       name="profession"
                       class="form-control"
                       value="{{ old(
                           'profession',
                           $femme->profession
                       ) }}"
                       placeholder="Ex. Commerçante">

            </div>

        </div>

        <hr class="my-4">

        {{-- LOCALISATION GEOGRAPHIQUE --}}

        <h5 class="border-start border-4 border-info ps-3 mb-4">

            <i class="bi bi-geo-alt me-2"></i>
            Localisation géographique

        </h5>

        <div id="erreurGeographie"
             class="alert alert-danger d-none"
             role="alert">
        </div>

        <div class="row g-4">

            <div class="col-md-6">

                <label for="region_id" class="form-label">
                    Région *
                </label>

                <select name="region_id"
                        id="region_id"
                        class="form-select"
                        required>

                    <option value="">
                        Sélectionner une région
                    </option>

                </select>

            </div>

            <div class="col-md-6">

                <label for="departement_id" class="form-label">
                    Département *
                </label>

                <select name="departement_id"
                        id="departement_id"
                        class="form-select"
                        required
                        disabled>

                    <option value="">
                        Sélectionner un département
                    </option>

                </select>

            </div>

            <div class="col-md-6">

                <label for="commune_id" class="form-label">
                    Commune *
                </label>

                <select name="commune_id"
                        id="commune_id"
                        class="form-select"
                        required
                        disabled>

                    <option value="">
                        Sélectionner une commune
                    </option>

                </select>

            </div>

            <div class="col-md-6">

                <label for="quartier_id" class="form-label">
                    Quartier ou village *
                </label>

                <select name="quartier_id"
                        id="quartier_id"
                        class="form-select"
                        required
                        disabled>

                    <option value="">
                        Sélectionner une localité
                    </option>

                </select>

            </div>

        </div>

        <hr class="my-4">

        {{-- INFORMATIONS ADMINISTRATIVES --}}

        <h5 class="border-start border-4 border-info ps-3 mb-4">

            <i class="bi bi-clipboard-check me-2"></i>
            Informations de recensement

        </h5>

        <div class="row g-4">

            <div class="col-md-6">

                <label class="form-label">
                    {{ $edition
                        ? 'Agent ayant créé la fiche'
                        : 'Agent recenseur' }}
                </label>

                <input type="text"
                       class="form-control"
                       value="{{ $edition
                           ? ($femme->agent?->name ?? 'Non renseigné')
                           : auth()->user()->name }}"
                       readonly>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Statut après enregistrement
                </label>

                <input type="text"
                       class="form-control"
                       value="En attente de validation"
                       readonly>

            </div>

        </div>

        <div class="alert alert-info mt-4">

            <i class="bi bi-info-circle me-2"></i>

            La fiche sera soumise à validation
            après son enregistrement.

        </div>

        <hr class="my-4">

        {{-- BOUTONS --}}

        <div class="d-flex justify-content-end gap-3">

            <a href="{{ route('femmes.index') }}"
               class="btn btn-outline-secondary">

                Annuler

            </a>

            <button type="submit"
                    id="btnEnregistrer"
                    class="btn btn-primary"
                    disabled>

                <i class="bi bi-check-circle me-2"></i>

                {{ $edition
                    ? 'Enregistrer les modifications'
                    : 'Enregistrer la fiche' }}

            </button>

        </div>

    </form>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const endpoint = @json(route('femmes.geographie'));
    const selection = {{ Illuminate\Support\Js::from($selection) }};

    const niveaux = [
        'regions',
        'departements',
        'communes',
        'quartiers'
    ];

    const champs = {
        regions: document.getElementById('region_id'),
        departements: document.getElementById('departement_id'),
        communes: document.getElementById('commune_id'),
        quartiers: document.getElementById('quartier_id')
    };

    const labels = {
        regions: 'Sélectionner une région',
        departements: 'Sélectionner un département',
        communes: 'Sélectionner une commune',
        quartiers: 'Sélectionner une localité'
    };

    const erreur = document.getElementById('erreurGeographie');

    const bouton = document.getElementById('btnEnregistrer');

    let requete = null;

    function vider(niveau) {

        champs[niveau].replaceChildren(
            new Option(labels[niveau], '')
        );

        champs[niveau].disabled = true;

    }

    function verifierFormulaire() {

        bouton.disabled = !niveaux.every(
            niveau => champs[niveau].value !== ''
        );

    }

    async function charger(
        niveau,
        parent = null,
        valeur = null,
        signal
    ) {

        vider(niveau);

        const url = new URL(endpoint);

        url.searchParams.set('niveau', niveau);

        if (parent) {
            url.searchParams.set('parent_id', parent);
        }

        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json'
            },
            signal
        });

        if (!response.ok) {
            throw new Error('Erreur de chargement.');
        }

        const donnees = await response.json();

        for (const item of donnees) {

            champs[niveau].add(
                new Option(item.nom, item.id)
            );

        }

        champs[niveau].disabled = false;

        if (valeur) {
            champs[niveau].value = String(valeur);
        }

    }

    async function executer(action) {

        if (requete) {
            requete.abort();
        }

        const controleur = new AbortController();

        requete = controleur;

        erreur.classList.add('d-none');

        bouton.disabled = true;

        try {

            await action(controleur.signal);

        } catch (e) {

            if (e.name !== 'AbortError') {

                erreur.textContent =
                    'Impossible de charger les localités.';

                erreur.classList.remove('d-none');

            }

        } finally {

            if (requete === controleur) {
                verifierFormulaire();
            }

        }

    }

    niveaux.forEach(function (niveau, index) {

        champs[niveau].addEventListener('change', function () {

            const suivants = niveaux.slice(index + 1);

            suivants.forEach(vider);

            executer(async function (signal) {

                if (
                    suivants.length > 0
                    && champs[niveau].value
                ) {

                    await charger(
                        suivants[0],
                        champs[niveau].value,
                        null,
                        signal
                    );

                }

            });

        });

    });

    executer(async function (signal) {

        await charger(
            'regions',
            null,
            selection.regions,
            signal
        );

        for (let i = 1; i < niveaux.length; i++) {

            const precedent = niveaux[i - 1];

            if (!champs[precedent].value) {
                break;
            }

            await charger(
                niveaux[i],
                champs[precedent].value,
                selection[niveaux[i]],
                signal
            );

        }

    });

});

</script>

@endsection