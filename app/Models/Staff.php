<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staffs';

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
    ];

    public function tirageDisposal()
    {
        return $this->hasOne(TirageDisposal::class);
    }

    public function getFullNameAttribute()
    {
        return trim($this->nom . ' ' . $this->prenom);
    }
}
