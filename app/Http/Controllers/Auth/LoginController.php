<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Afficher le formulaire de connexion.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Authentifier l'utilisateur.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([

            'email' => ['required', 'email'],

            'password' => ['required', 'string'],

        ], [

            'email.required' => 'L’adresse e-mail est obligatoire.',

            'email.email' => 'L’adresse e-mail est invalide.',

            'password.required' => 'Le mot de passe est obligatoire.',

        ]);

        // Autoriser uniquement les comptes actifs.
        $credentials['is_active'] = true;

        if (Auth::attempt($credentials)) {

            // Sécuriser la session.
            $request->session()->regenerate();

            // Vérifier la permission d'accès au dashboard.
            if (!Auth::user()->can('dashboard.consulter')) {

                Auth::logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Vous ne disposez pas des permissions nécessaires.',
                ])->onlyInput('email');
            }

            // Redirection vers le dashboard personnalisé.
            return redirect()->route('dashboard');

        }

        return back()->withErrors([
            'email' => 'Identifiants incorrects ou compte inactif.',
        ])->onlyInput('email');
    }

    /**
     * Déconnecter l'utilisateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}