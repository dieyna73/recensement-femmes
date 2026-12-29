<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Departement;
use App\Models\Arrondissement;
use App\Models\Commune;
use App\Models\Quartier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class QuartierController extends Controller
{
    private function territoires(): array
    {
        return [

            'regions' => Region::orderBy('nom')->get(),

            'departements' => Departement::orderBy('nom')->get(),

            'arrondissements' => Arrondissement::orderBy('nom')->get(),

            'communes' => Commune::orderBy('nom')->get(),

        ];
    }

    public function index(Request $request)
    {
        $request->validate([

            'q' => 'nullable|string|max:100',

            'region_id' => 'nullable|integer|exists:regions,id',

            'departement_id' => 'nullable|integer|exists:departements,id',

            'arrondissement_id' => 'nullable|integer|exists:arrondissements,id',

            'commune_id' => 'nullable|integer|exists:communes,id',

            'type' => 'nullable|in:quartier,village',

        ]);

        $quartiers = Quartier::with([
            'commune.departement.region',
            'commune.arrondissement',
        ])

            ->when($request->filled('q'), function ($query) use ($request) {

                $query->where('nom', 'ilike', '%'.$request->q.'%');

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

            ->when($request->filled('arrondissement_id'), function ($query) use ($request) {

                $query->whereHas('commune', function ($query) use ($request) {

                    $query->where('arrondissement_id', $request->arrondissement_id);

                });

            })

            ->when($request->filled('commune_id'), function ($query) use ($request) {

                $query->where('commune_id', $request->commune_id);

            })

            ->when($request->filled('type'), function ($query) use ($request) {

                $query->where('type', $request->type);

            })

            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('quartiers.index', array_merge(
            $this->territoires(),
            compact('quartiers')
        ));
    }

    public function create()
    {
        $quartier = new Quartier();

        return view('quartiers.form', array_merge(
            $this->territoires(),
            compact('quartier')
        ));
    }

    private function valider(
        Request $request,
        ?Quartier $quartier = null
    ): array
    {
        $nomUnique = Rule::unique('quartiers', 'nom')
            ->where('commune_id', $request->input('commune_id'))
            ->where('type', $request->input('type'));

        $codeUnique = Rule::unique('quartiers', 'code');

        if ($quartier !== null) {

            $nomUnique->ignore($quartier->id);

            $codeUnique->ignore($quartier->id);

        }

        $data = $request->validate([

            'region_id' => 'required|integer|exists:regions,id',

            'departement_id' => [
                'required',
                'integer',
                Rule::exists('departements', 'id')
                    ->where('region_id', $request->input('region_id')),
            ],

            'commune_id' => [
                'required',
                'integer',
                Rule::exists('communes', 'id')
                    ->where('departement_id', $request->input('departement_id')),
            ],

            'nom' => [
                'required',
                'string',
                'max:255',
                $nomUnique,
            ],

            'type' => 'required|in:quartier,village',

            'code' => [
                'nullable',
                'string',
                'max:50',
                $codeUnique,
            ],

        ]);

        unset($data['region_id'], $data['departement_id']);

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->valider($request);

        Quartier::create($data);

        return redirect()
            ->route('quartiers.index')
            ->with('success', 'Localité enregistrée avec succès.');
    }

    public function show(Quartier $quartier)
    {
        $quartier->load([
            'commune.departement.region',
            'commune.arrondissement',
        ]);

        return view('quartiers.show', compact('quartier'));
    }

    public function edit(Quartier $quartier)
    {
        $quartier->load('commune.departement');

        return view('quartiers.form', array_merge(
            $this->territoires(),
            compact('quartier')
        ));
    }

    public function update(
        Request $request,
        Quartier $quartier
    ) {
        $data = $this->valider($request, $quartier);

        $quartier->update($data);

        return redirect()
            ->route('quartiers.index')
            ->with('success', 'Localité modifiée avec succès.');
    }

    public function destroy(Quartier $quartier)
    {
        try {

            $quartier->delete();

        } catch (QueryException $exception) {

            if (($exception->errorInfo[0] ?? null) === '23503') {

                return back()->with(
                    'error',
                    'Cette localité est utilisée par un autre enregistrement.'
                );

            }

            throw $exception;
        }

        return redirect()
            ->route('quartiers.index')
            ->with('success', 'Localité supprimée avec succès.');
    }
}