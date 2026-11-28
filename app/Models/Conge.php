<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conge extends Model
{
    use HasFactory;
    const STATUS_EN_ATTENTE = 'en_attente';
    const STATUS_ACCEPTE = 'accepte';
    const STATUS_REFUSE = 'refuse';
protected $fillable = [
'employee_id',
'date_debut',
'date_fin',
'type_conge',
'reason',
'status'
];
    // Relation m3a Employee
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
