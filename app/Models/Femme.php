<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Femme extends Model
{
    protected $table = 'femmes';

    protected $fillable = [
        'prenom',
        'nom',
        'date_naissance',
        'profession',
        'quartier_id',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'validated_at' => 'datetime',
        ];
    }

    public function quartier()
    {
        return $this->belongsTo(Quartier::class);
    }

    public function agent()
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function validateur()
    {
        return $this->belongsTo(
            User::class,
            'validated_by'
        );
    }

    public function scopeAccessiblePar(
        Builder $query,
        User $user
    ): Builder
    {
        if (!$user->is_active) {

            return $query->whereRaw('1 = 0');

        }

        if ($user->hasRole('super-administrateur')) {

            return $query;

        }

        if ($user->hasRole('agent-recenseur')) {

            return $query->whereHas(
                'quartier.agents',

                function ($query) use ($user) {

                    $query->where('users.id', $user->id);

                }
            );
        }

        // Refus par défaut pour les autres rôles
        // tant que leurs périmètres ne sont pas configurés.

        return $query->whereRaw('1 = 0');
    }
}