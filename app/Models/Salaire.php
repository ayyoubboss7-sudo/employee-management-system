<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class Salaire extends Model
{
      protected $fillable = [
    'mois',
    'annee',
    'montant',  
    'employee_id'
];
   public function employee()
{
    return $this->belongsTo(Employee::class);
}
}
