<?php

namespace App\Http\Controllers\RH;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Conge;
use App\Models\Absence;
use App\Models\Salaire;

class DashboardController extends Controller
{



public function index()
{

$employees = Employee::count();
$conges = Conge::where('statut','en_attente')->count();
$absences = Absence::whereMonth('date_absence', now()->month)->count();
$salaires = Salaire::count();

$months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

$absenceData = [];

for ($i = 1; $i <= 12; $i++) {
    
$absenceData[] = Absence::whereMonth('date_absence', $i)->count();

}

return view('rh.dashboard', compact(
'employees',
'conges',
'absences',
'salaires',
'months',
'absenceData'
));

}

}