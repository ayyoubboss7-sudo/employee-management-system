<?php

namespace App\Models;

use App\Models\Absence;
use App\Models\Conge;
use App\Models\Salaire;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
    'matricule',
    'nom',
    'prenom',
    'email',
    'telephone',
    'poste',
    'date_embauche',
    'salaire_base',
    'photo'
];
    public function user()
{
    return $this->hasOne(User::class);
}
public function conges()
{
    return $this->hasMany(Conge::class);
}
public function absences()
{
    return $this->hasMany(Absence::class);
}
public function salaires()
{
    return $this->hasMany(Salaire::class);
}
}
