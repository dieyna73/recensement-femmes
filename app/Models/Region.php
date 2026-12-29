<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $table = 'regions';

    protected $fillable = [
        'nom',
        'code',
    ];

    public function departements()
    {
        return $this->hasMany(Departement::class);
    }
}