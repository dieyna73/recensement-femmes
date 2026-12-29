<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class DepartementController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
            'region_id' => 'nullable|integer|exists:regions,id',
        ]);

        $regions = Region::orderBy('nom')->get();

        $departements = Departement::with('region')
            ->withCount(['arrondissements', 'communes'])

            ->when($request->filled('q'), function ($query) use ($request) {

                $query->where('nom', 'ilike', '%'.$request->q.'%');

            })

            ->when($request->filled('region_id'), function ($query) use ($request) {

                $query->where('region_id', $request->region_id);

            })

            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('departements.index', compact(
            'departements',
            'regions'
        ));
    }

    public function create()
    {
        $departement = new Departement();

        $regions = Region::orderBy('nom')->get();

        return view('departements.form', compact(
            'departement',
            'regions'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'region_id' => 'required|integer|exists:regions,id',

            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departements', 'nom')
                    ->where('region_id', $request->input('region_id')),
            ],

            'code' => 'nullable|string|max:50|unique:departements,code',

        ]);

        Departement::create($data);

        return redirect()
            ->route('departements.index')
            ->with('success', 'Département enregistré avec succès.');
    }

    public function show(Departement $departement)
    {
        $departement->load([
            'region',
            'arrondissements',
            'communes',
        ]);

        return view('departements.show', compact('departement'));
    }

    public function edit(Departement $departement)
    {
        $regions = Region::orderBy('nom')->get();

        return view('departements.form', compact(
            'departement',
            'regions'
        ));
    }

    public function update(
        Request $request,
        Departement $departement
    ) {
        $data = $request->validate([

            'region_id' => 'required|integer|exists:regions,id',

            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('departements', 'nom')
                    ->where('region_id', $request->input('region_id'))
                    ->ignore($departement->id),
            ],

            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('departements', 'code')
                    ->ignore($departement->id),
            ],

        ]);

        if (
            (int) $data['region_id'] !== (int) $departement->region_id
            && (
                $departement->arrondissements()->exists()
                || $departement->communes()->exists()
            )
        ) {
            return back()->withInput()->withErrors([
                'region_id' => 'Ce département contient déjà des subdivisions.',
            ]);
        }

        $departement->update($data);

        return redirect()
            ->route('departements.index')
            ->with('success', 'Département modifié avec succès.');
    }

    public function destroy(Departement $departement)
    {
        if (
            $departement->arrondissements()->exists()
            || $departement->communes()->exists()
        ) {

            return back()->with(
                'error',
                'Impossible de supprimer un département contenant des subdivisions.'
            );
        }

        try {

            $departement->delete();

        } catch (QueryException $exception) {

            if (($exception->errorInfo[0] ?? null) === '23503') {

                return back()->with(
                    'error',
                    'Ce département est utilisé par un autre enregistrement.'
                );
            }

            throw $exception;
        }

        return redirect()
            ->route('departements.index')
            ->with('success', 'Département supprimé avec succès.');
    }
}