<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Departement;
use App\Models\Arrondissement;
use App\Models\Commune;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class CommuneController extends Controller
{
    private function territoires(): array
    {
        return [
            'regions' => Region::orderBy('nom')->get(),

            'departements' => Departement::orderBy('nom')->get(),

            'arrondissements' => Arrondissement::orderBy('nom')->get(),
        ];
    }

    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
            'region_id' => 'nullable|integer|exists:regions,id',
            'departement_id' => 'nullable|integer|exists:departements,id',
            'arrondissement_id' => 'nullable|integer|exists:arrondissements,id',
        ]);

        $communes = Commune::with([
            'departement.region',
            'arrondissement',
        ])
            ->withCount('quartiers')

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

            ->when($request->filled('arrondissement_id'), function ($query) use ($request) {

                $query->where('arrondissement_id', $request->arrondissement_id);

            })

            ->orderBy('nom')
            ->paginate(15)
            ->withQueryString();

        return view('communes.index', array_merge(
            $this->territoires(),
            compact('communes')
        ));
    }

    public function create()
    {
        $commune = new Commune();

        return view('communes.form', array_merge(
            $this->territoires(),
            compact('commune')
        ));
    }

    private function valider(
        Request $request,
        ?Commune $commune = null
    ): array
    {
        $nomUnique = Rule::unique('communes', 'nom')
            ->where('departement_id', $request->input('departement_id'));

        $codeUnique = Rule::unique('communes', 'code');

        if ($commune !== null) {

            $nomUnique->ignore($commune->id);

            $codeUnique->ignore($commune->id);

        }

        $data = $request->validate([

            'region_id' => 'required|integer|exists:regions,id',

            'departement_id' => [
                'required',
                'integer',
                Rule::exists('departements', 'id')
                    ->where('region_id', $request->input('region_id')),
            ],

            'arrondissement_id' => [
                'nullable',
                'integer',
                Rule::exists('arrondissements', 'id')
                    ->where(
                        'departement_id',
                        $request->input('departement_id')
                    ),
            ],

            'nom' => [
                'required',
                'string',
                'max:255',
                $nomUnique,
            ],

            'code' => [
                'nullable',
                'string',
                'max:50',
                $codeUnique,
            ],

        ]);

        unset($data['region_id']);

        $data['arrondissement_id'] = $data['arrondissement_id'] ?? null;

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->valider($request);

        Commune::create($data);

        return redirect()
            ->route('communes.index')
            ->with('success', 'Commune enregistrée avec succès.');
    }

    public function show(Commune $commune)
    {
        $commune->load([
            'departement.region',
            'arrondissement',
            'quartiers',
        ]);

        return view('communes.show', compact('commune'));
    }

    public function edit(Commune $commune)
    {
        $commune->load('departement');

        return view('communes.form', array_merge(
            $this->territoires(),
            compact('commune')
        ));
    }

    public function update(Request $request, Commune $commune)
    {
        $data = $this->valider($request, $commune);

        $rattachementModifie =
            (int) $data['departement_id'] !== (int) $commune->departement_id
            ||
            (int) $data['arrondissement_id'] !== (int) $commune->arrondissement_id;

        if ($rattachementModifie && $commune->quartiers()->exists()) {

            return back()->withInput()->withErrors([

                'departement_id' =>
                    'Cette commune contient déjà des quartiers ou villages.',

            ]);
        }

        $commune->update($data);

        return redirect()
            ->route('communes.index')
            ->with('success', 'Commune modifiée avec succès.');
    }

    public function destroy(Commune $commune)
    {
        if ($commune->quartiers()->exists()) {

            return back()->with(
                'error',
                'Impossible de supprimer une commune contenant des quartiers ou villages.'
            );
        }

        try {

            $commune->delete();

        } catch (QueryException $exception) {

            if (($exception->errorInfo[0] ?? null) === '23503') {

                return back()->with(
                    'error',
                    'Cette commune est utilisée par un autre enregistrement.'
                );
            }

            throw $exception;
        }

        return redirect()
            ->route('communes.index')
            ->with('success', 'Commune supprimée avec succès.');
    }
}