<?php

namespace App\Policies;

use App\Models\Femme;
use App\Models\User;
use App\Models\Quartier;

class FemmePolicy
{
    private function roleAutorise(User $user): bool
    {
        return $user->is_active
            && $user->hasAnyRole([
                'super-administrateur',
                'agent-recenseur',
            ]);
    }

    public function viewAny(User $user): bool
    {
        return $this->roleAutorise($user)
            && $user->can('femmes.consulter');
    }

    public function view(User $user, Femme $femme): bool
    {
        return $this->viewAny($user)
            && Femme::accessiblePar($user)
                ->whereKey($femme->id)
                ->exists();
    }

        public function create(User $user): bool
    {
        return $this->roleAutorise($user)
            && $user->can('femmes.creer');
    }

    public function update(User $user, Femme $femme): bool
    {
        if (
            !$this->view($user, $femme)
            || !$user->can('femmes.modifier')
            || $femme->statut === 'validee'
        ) {
            return false;
        }

        return $user->hasRole('super-administrateur')
            || (int) $femme->created_by === (int) $user->id;
    }

    public function valider(User $user, Femme $femme): bool
    {
        return $this->view($user, $femme)
            && $user->hasRole('super-administrateur')
            && $user->can('femmes.valider');
    }

    public function delete(User $user, Femme $femme): bool
    {
        return false;
    }
}