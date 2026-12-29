<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:100',
        ]);

        $utilisateurs = User::with('roles')
            ->when($request->filled('q'), function ($query) use ($request) {

                $query->where(function ($query) use ($request) {

                    $query->where('name', 'ilike', '%'.$request->q.'%')
                        ->orWhere('email', 'ilike', '%'.$request->q.'%');

                });

            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('utilisateurs.index', compact('utilisateurs'));
    }

    private function rolesDisponibles()
    {
        return Role::where('guard_name', 'web')
            ->where('name', '!=', 'super-administrateur')
            ->orderBy('name')
            ->get();
    }

    private function verifierModification(User $utilisateur): void
    {
        abort_if(
            $utilisateur->hasRole('super-administrateur')
            || $utilisateur->is(auth()->user()),
            403,
            'Ce compte est protégé.'
        );
    }

    public function create()
    {
        $utilisateur = new User();

        $roles = $this->rolesDisponibles();

        return view('utilisateurs.form', compact(
            'utilisateur',
            'roles'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',

            'email' => 'required|email|max:255|unique:users,email',

            'password' => 'required|string|min:8|max:72|confirmed',

            'role' => [
                'required',
                'string',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web')
                    ->whereNot('name', 'super-administrateur'),
            ],

        ], [
            'name.required' => 'Le nom complet est obligatoire.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail est invalide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'role.required' => 'Veuillez sélectionner un rôle.',
            'role.exists' => 'Le rôle sélectionné est invalide.',
        ]);

        DB::transaction(function () use ($data) {

            $utilisateur = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_active' => false,
            ]);

            $utilisateur->assignRole($data['role']);

        });

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $utilisateur)
    {
        $utilisateur->load('roles');

        return view('utilisateurs.show', compact('utilisateur'));
    }

    public function edit(User $utilisateur)
    {
        $this->verifierModification($utilisateur);

        $roles = $this->rolesDisponibles();

        return view('utilisateurs.form', compact(
            'utilisateur',
            'roles'
        ));
    }

    public function update(Request $request, User $utilisateur)
    {
        $this->verifierModification($utilisateur);

        $data = $request->validate([

            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($utilisateur->id),
            ],

            'role' => [
                'required',
                'string',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web')
                    ->whereNot('name', 'super-administrateur'),
            ],

        ], [
            'name.required' => 'Le nom complet est obligatoire.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail est invalide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'role.required' => 'Veuillez sélectionner un rôle.',
            'role.exists' => 'Le rôle sélectionné est invalide.',
        ]);

        DB::transaction(function () use ($data, $utilisateur) {

            $utilisateur->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $utilisateur->syncRoles([$data['role']]);

        });

        return redirect()
            ->route('utilisateurs.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    public function changerStatut(
        Request $request,
        User $utilisateur
    ) {
        $this->verifierModification($utilisateur);

        $data = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $utilisateur->update([
            'is_active' => $data['is_active'],
        ]);

        return back()->with(
            'success',
            $utilisateur->is_active
                ? 'Compte activé avec succès.'
                : 'Compte désactivé avec succès.'
        );
    }
}