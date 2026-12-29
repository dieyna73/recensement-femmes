<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $totalUtilisateurs = null;
        $utilisateursActifs = null;
        $utilisateursInactifs = null;
        $totalRoles = null;

        if ($user->can('utilisateurs.gerer')) {

            $totalUtilisateurs = User::count();

            $utilisateursActifs = User::where(
                'is_active', true
            )->count();

            $utilisateursInactifs = User::where(
                'is_active', false
            )->count();
        }

        if ($user->can('roles.gerer')) {
            $totalRoles = Role::count();
        }

        return view('andu.secure.dashboard', compact(
            'totalUtilisateurs',
            'utilisateursActifs',
            'utilisateursInactifs',
            'totalRoles'
        ));
    }
}