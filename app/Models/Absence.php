<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    public const STATUS_PENDING = 'en_attente';
    public const STATUS_ACCEPTED = 'accepte';
    public const STATUS_REFUSED = 'refuse';

    protected $fillable = [
        'employee_id',
        'date_absence',
        'date_fin',
        'justification',
        'statut',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
