<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $table = 'departements';

    protected $fillable = [
        'region_id',
        'nom',
        'code',
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function arrondissements()
    {
        return $this->hasMany(Arrondissement::class);
    }

    public function communes()
    {
        return $this->hasMany(Commune::class);
    }
}