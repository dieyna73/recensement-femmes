<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Departement;
use App\Models\Arrondissement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ArrondissementController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([

            'q' => 'nullable|string|max:100',

            'region_id' => 'nullable|integer|exists:regions,id',

            'departement_id' => [
                'nullable',
                'integer',
                Rule::exists('departements', 'id')
                    ->when(
                        $request->filled('region_id'),
                        fn ($rule) => $rule->where(
                            'region_id',
                            $request->input('region_id')
                        )
                    ),
            ],

        ]);

        $regions = Region::orderBy('nom')->get();

        $departements = Departement::orderBy('nom')->get();

        $arrondissements = Arrondissement::with('departement.region')
            ->withCount('communes')

            ->when($request->filled('q'), function ($query) use ($request) {

                $query->where('nom', 'ilike', '%'.$request->q.'%');

            })

            ->when($request->filled('region_id'), function ($query) use ($request) {

                $query->whereHas('departement', function ($query) use ($request) {

                    $query->where('region_id', $request->region_id);

                });

            })

            ->when($request->filled('departement_id'), function ($query) use ($request) {

                $query->where('departement_id', $request->departement_id);

            })

            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('arrondissements.index', compact(
            'arrondissements',
            'regions',
            'departements'
        ));
    }

    public function create()
    {
        $arrondissement = new Arrondissement();

        $regions = Region::orderBy('nom')->get();

        $departements = Departement::orderBy('nom')->get();

        return view('arrondissements.form', compact(
            'arrondissement',
            'regions',
            'departements'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'region_id' => 'required|integer|exists:regions,id',

            'departement_id' => [
                'required',
                'integer',
                Rule::exists('departements', 'id')
                    ->where('region_id', $request->input('region_id')),
            ],

            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('arrondissements', 'nom')
                    ->where('departement_id', $request->input('departement_id')),
            ],

            'code' => 'nullable|string|max:50|unique:arrondissements,code',

        ]);

        unset($data['region_id']);

        Arrondissement::create($data);

        return redirect()
            ->route('arrondissements.index')
            ->with('success', 'Arrondissement enregistré avec succès.');
    }

    public function show(Arrondissement $arrondissement)
    {
        $arrondissement->load([
            'departement.region',
            'communes',
        ]);

        return view('arrondissements.show', compact('arrondissement'));
    }

    public function edit(Arrondissement $arrondissement)
    {
        $arrondissement->load('departement');

        $regions = Region::orderBy('nom')->get();

        $departements = Departement::orderBy('nom')->get();

        return view('arrondissements.form', compact(
            'arrondissement',
            'regions',
            'departements'
        ));
    }

    public function update(
        Request $request,
        Arrondissement $arrondissement
    ) {
        $data = $request->validate([

            'region_id' => 'required|integer|exists:regions,id',

            'departement_id' => [
                'required',
                'integer',
                Rule::exists('departements', 'id')
                    ->where('region_id', $request->input('region_id')),
            ],

            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('arrondissements', 'nom')
                    ->where('departement_id', $request->input('departement_id'))
                    ->ignore($arrondissement->id),
            ],

            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('arrondissements', 'code')
                    ->ignore($arrondissement->id),
            ],

        ]);

        if (
            (int) $data['departement_id'] !== (int) $arrondissement->departement_id
            && $arrondissement->communes()->exists()
        ) {

            return back()->withInput()->withErrors([
                'departement_id' => 'Cet arrondissement contient déjà des communes.',
            ]);

        }

        unset($data['region_id']);

        $arrondissement->update($data);

        return redirect()
            ->route('arrondissements.index')
            ->with('success', 'Arrondissement modifié avec succès.');
    }

    public function destroy(Arrondissement $arrondissement)
    {
        if ($arrondissement->communes()->exists()) {

            return back()->with(
                'error',
                'Impossible de supprimer un arrondissement contenant des communes.'
            );
        }

        try {

            $arrondissement->delete();

        } catch (QueryException $exception) {

            if (($exception->errorInfo[0] ?? null) === '23503') {

                return back()->with(
                    'error',
                    'Cet arrondissement est utilisé par un autre enregistrement.'
                );

            }

            throw $exception;
        }

        return redirect()
            ->route('arrondissements.index')
            ->with('success', 'Arrondissement supprimé avec succès.');
    }
}