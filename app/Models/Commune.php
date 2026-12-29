<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    protected $table = 'communes';

    protected $fillable = [
        'departement_id',
        'arrondissement_id',
        'nom',
        'code',
    ];

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }

    public function arrondissement()
    {
        return $this->belongsTo(Arrondissement::class);
    }

    public function quartiers()
    {
        return $this->hasMany(Quartier::class);
    }
}