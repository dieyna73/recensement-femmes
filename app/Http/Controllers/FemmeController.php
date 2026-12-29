<?php

namespace App\Http\Controllers;

use App\Models\Femme;
use App\Models\Region;
use App\Models\Departement;
use App\Models\Commune;
use App\Models\Quartier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FemmeController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Femme::class);

        $request->validate([
            'q' => 'nullable|string|max:100',
            'statut' => 'nullable|in:en_attente,validee,a_verifier',
        ]);

        $femmes = Femme::accessiblePar($request->user())

            ->with([
                'quartier.commune.departement.region',
                'agent',
            ])

            ->when($request->filled('q'), function ($query) use ($request) {

                $query->where(function ($query) use ($request) {

                    $query->where('nom', 'ilike', '%'.$request->q.'%')

                        ->orWhere('prenom', 'ilike', '%'.$request->q.'%');

                });

            })

            ->when($request->filled('statut'), function ($query) use ($request) {

                $query->where('statut', $request->statut);

            })

            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('femmes.index', compact('femmes'));
    }

        public function create()
    {
        Gate::authorize('create', Femme::class);

        $femme = new Femme();

        $aLocalite = Quartier::accessiblePar(
            auth()->user()
        )->exists();

        return view('femmes.form', compact(
            'femme',
            'aLocalite'
        ));
    }

    private function valider(Request $request): array
    {
        $data = $request->validate([

            'prenom' => 'required|string|max:255',

            'nom' => 'required|string|max:255',

            'date_naissance' => 'nullable|date|before_or_equal:today',

            'profession' => 'nullable|string|max:255',

            'region_id' => 'required|integer',

            'departement_id' => 'required|integer',

            'commune_id' => 'required|integer',

            'quartier_id' => 'required|integer',

        ]);

        // Rechercher uniquement parmi les localités autorisées.

        $quartier = Quartier::accessiblePar($request->user())

            ->with('commune.departement')

            ->findOrFail($data['quartier_id']);

        // Vérifier la cohérence des choix géographiques.

        if (
            (int) $quartier->commune_id !== (int) $data['commune_id']

            || (int) $quartier->commune->departement_id
                !== (int) $data['departement_id']

            || (int) $quartier->commune->departement->region_id
                !== (int) $data['region_id']
        ) {

            throw ValidationException::withMessages([

                'quartier_id' => 'La localisation sélectionnée est incohérente.',

            ]);
        }

        unset(
            $data['region_id'],
            $data['departement_id'],
            $data['commune_id']
        );

        return $data;
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Femme::class);

        $data = $this->valider($request);

        $femme = new Femme($data);

        $femme->created_by = $request->user()->id;

        $femme->statut = 'en_attente';

        $femme->save();

        return redirect()
            ->route('femmes.index')
            ->with('success', 'Recensement enregistré avec succès.');
    }

    public function show(Femme $femme)
    {
        Gate::authorize('view', $femme);

        $femme->load([
            'quartier.commune.departement.region',
            'quartier.commune.arrondissement',
            'agent',
            'validateur',
        ]);

        return view('femmes.show', compact('femme'));
    }

    public function edit(Femme $femme)
    {
        Gate::authorize('update', $femme);

        $femme->load('quartier.commune.departement');

        return view('femmes.form', compact('femme'));
    }

    public function update(Request $request, Femme $femme)
    {
        Gate::authorize('update', $femme);

        $data = $this->valider($request);

        $femme->fill($data);

        $femme->statut = 'en_attente';

        $femme->validated_by = null;

        $femme->validated_at = null;

        $femme->save();

        return redirect()
            ->route('femmes.index')
            ->with('success', 'Fiche modifiée avec succès.');
    }

   public function geographie(Request $request)
{
    Gate::authorize('viewAny', Femme::class);

    $data = $request->validate([
        'niveau' => 'required|in:regions,departements,communes,quartiers',
        'parent_id' => 'required_unless:niveau,regions|nullable|integer|min:1',
    ]);

    $user = $request->user();

    $parent = $data['parent_id'] ?? null;

    $filtre = function ($query) use ($user) {

        $query->accessiblePar($user);

    };

    $query = match ($data['niveau']) {

        'regions' => \App\Models\Region::query()
            ->whereHas(
                'departements.communes.quartiers',
                $filtre
            ),

        'departements' => \App\Models\Departement::query()
            ->where('region_id', $parent)
            ->whereHas('communes.quartiers', $filtre),

        'communes' => \App\Models\Commune::query()
            ->where('departement_id', $parent)
            ->whereHas('quartiers', $filtre),

        'quartiers' => \App\Models\Quartier::query()
            ->accessiblePar($user)
            ->where('commune_id', $parent),

    };

    return response()->json(
        $query->orderBy('nom')->get(['id', 'nom'])
    );
}

    
    public function changerStatut(
    Request $request,
    Femme $femme
) {
    Gate::authorize('valider', $femme);

    $data = $request->validate([
        'statut' => 'required|in:validee,a_verifier',
    ]);

    DB::transaction(function () use ($data, $femme) {

        $fiche = Femme::query()
            ->lockForUpdate()
            ->findOrFail($femme->id);

        Gate::authorize('valider', $fiche);

        abort_if(
            $fiche->statut === 'validee',
            403,
            'Cette fiche est déjà validée.'
        );

        $fiche->statut = $data['statut'];

        if ($data['statut'] === 'validee') {

            $fiche->validated_by = auth()->id();
            $fiche->validated_at = now();

        } else {

            $fiche->validated_by = null;
            $fiche->validated_at = null;

        }

        $fiche->save();

    });

    return back()->with(
        'success',
        $data['statut'] === 'validee'
            ? 'Fiche validée avec succès.'
            : 'Fiche retournée pour vérification.'
    );
}
}