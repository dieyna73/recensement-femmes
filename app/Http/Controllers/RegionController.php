<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class RegionController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
        ]);

        $regions = Region::withCount('departements')
            ->when($request->filled('q'), function ($query) use ($request) {

                $query->where('nom', 'ilike', '%'.$request->q.'%');

            })
            ->orderBy('nom')
            ->paginate(10)
            ->withQueryString();

        return view('regions.index', compact('regions'));
    }

    public function create()
    {
        $region = new Region();

        return view('regions.form', compact('region'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'nom' => 'required|string|max:255|unique:regions,nom',

            'code' => 'nullable|string|max:50|unique:regions,code',

        ]);

        Region::create($data);

        return redirect()
            ->route('regions.index')
            ->with('success', 'Région enregistrée avec succès.');
    }

    public function show(Region $region)
    {
        $region->load([
            'departements' => function ($query) {
                $query->orderBy('nom');
            },
        ]);

        return view('regions.show', compact('region'));
    }

    public function edit(Region $region)
    {
        return view('regions.form', compact('region'));
    }

    public function update(Request $request, Region $region)
    {
        $data = $request->validate([

            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('regions', 'nom')
                    ->ignore($region->id),
            ],

            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('regions', 'code')
                    ->ignore($region->id),
            ],

        ]);

        $region->update($data);

        return redirect()
            ->route('regions.index')
            ->with('success', 'Région modifiée avec succès.');
    }

    public function destroy(Region $region)
    {
        if ($region->departements()->exists()) {

            return back()->with(
                'error',
                'Impossible de supprimer une région contenant des départements.'
            );

        }

        try {

            $region->delete();

        } catch (QueryException $exception) {

            if (($exception->errorInfo[0] ?? null) === '23503') {

                return back()->with(
                    'error',
                    'Cette région est utilisée par un autre enregistrement.'
                );

            }

            throw $exception;
        }

        return redirect()
            ->route('regions.index')
            ->with('success', 'Région supprimée avec succès.');
    }
}