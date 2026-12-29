<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Region;
use App\Models\Departement;
use App\Models\Commune;
use App\Models\Quartier;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    private function verifierAgent(User $utilisateur): void
    {
        abort_unless(
            $utilisateur->hasRole('agent-recenseur'),
            403,
            'Cet utilisateur ne possède pas le rôle Agent recenseur.'
        );
    }

    public function index(Request $request, User $utilisateur)
    {
        $this->verifierAgent($utilisateur);

        $request->validate([

            'region_id' => 'nullable|integer|exists:regions,id',

            'departement_id' => 'nullable|integer|exists:departements,id',

            'commune_id' => 'nullable|integer|exists:communes,id',

            'q' => 'nullable|string|max:100',

        ]);

        $regions = Region::orderBy('nom')->get();

        $departements = Departement::orderBy('nom')->get();

        $communes = Commune::orderBy('nom')->get();

        $quartiersAffectes = $utilisateur->quartiersAffectes()

            ->with('commune.departement.region')

            ->orderBy('quartiers.nom')

            ->get();

        $quartiersDisponibles = Quartier::with(
            'commune.departement.region'
        )

            ->whereDoesntHave('agents', function ($query) use ($utilisateur) {

                $query->where('users.id', $utilisateur->id);

            })

            ->when($request->filled('region_id'), function ($query) use ($request) {

                $query->whereHas('commune.departement', function ($query) use ($request) {

                    $query->where('region_id', $request->region_id);

                });

            })

            ->when($request->filled('departement_id'), function ($query) use ($request) {

                $query->whereHas('commune', function ($query) use ($request) {

                    $query->where('departement_id', $request->departement_id);

                });

            })

            ->when($request->filled('commune_id'), function ($query) use ($request) {

                $query->where('commune_id', $request->commune_id);

            })

            ->when($request->filled('q'), function ($query) use ($request) {

                $query->where('nom', 'ilike', '%'.$request->q.'%');

            })

            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('affectations.index', compact(

            'utilisateur',
            'regions',
            'departements',
            'communes',
            'quartiersAffectes',
            'quartiersDisponibles'

        ));
    }

    public function store(Request $request, User $utilisateur)
    {
        $this->verifierAgent($utilisateur);

        $data = $request->validate([

            'quartier_id' => 'required|integer|exists:quartiers,id',

        ]);

        $utilisateur->quartiersAffectes()
            ->syncWithoutDetaching([$data['quartier_id']]);

        return back()->with(
            'success',
            'Localité affectée à l’agent avec succès.'
        );
    }

    public function destroy(
        User $utilisateur,
        Quartier $quartier
    ) {
        $this->verifierAgent($utilisateur);

        $utilisateur->quartiersAffectes()
            ->detach($quartier->id);

        return back()->with(
            'success',
            'Affectation retirée avec succès.'
        );
    }
}