<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Quartier extends Model
{
    protected $table = 'quartiers';

    protected $fillable = [
        'commune_id',
        'nom',
        'type',
        'code',
    ];

    /**
     * Commune à laquelle appartient la localité.
     */
    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    /**
     * Agents recenseurs affectés à cette localité.
     */
    public function agents()
    {
        return $this->belongsToMany(
            User::class,
            'quartier_user',
            'quartier_id',
            'user_id'
        )->withTimestamps();
    }

    /**
     * Femmes recensées dans cette localité.
     */
    public function femmes()
    {
        return $this->hasMany(Femme::class);
    }

    /**
     * Limiter les localités selon les habilitations
     * géographiques de l'utilisateur.
     */
    public function scopeAccessiblePar(
        Builder $query,
        User $user
    ): Builder
    {
        // Refuser les comptes inactifs.
        if (!$user->is_active) {

            return $query->whereRaw('1 = 0');

        }

        // Accès national du Super administrateur.
        if ($user->hasRole('super-administrateur')) {

            return $query;

        }

        // Accès limité aux localités affectées.
        if ($user->hasRole('agent-recenseur')) {

            return $query->whereHas(
                'agents',

                function ($query) use ($user) {

                    $query->where('users.id', $user->id);

                }
            );
        }

        // Refuser les autres rôles non encore configurés.
        return $query->whereRaw('1 = 0');
    }
}