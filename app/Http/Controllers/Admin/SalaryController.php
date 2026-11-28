<?php

namespace App\Http\Controllers\Admin;
use App\Models\Employee;
use App\Models\Salaire;
use App\Models\Absence;
use Carbon\Carbon;
use App\Http\Controllers\Controller;

class SalaryController extends Controller
{
    public function index()
    {
        $salaires = Salaire::with('employee')->latest()->paginate(10);

        return view('salaires.index', compact('salaires'));
    }
    public function generate()
{

$month = Carbon::now()->month;
$year = Carbon::now()->year;

$employees = Employee::all();

foreach($employees as $employee){

$absences = Absence::where('employee_id',$employee->id)
->whereMonth('date_absence',$month)
->count();

$deduction = $absences * 100;

$salary = $employee->salaire_base - $deduction;
if(Salaire::where('employee_id',$employee->id)
->where('mois',$month)
->where('annee',$year)
->exists()){
continue;
}

Salaire::create([

'employee_id'=>$employee->id,
'mois'=>$month,
'annee'=>$year,
'montant'=>$salary

]);

}

return redirect()->back()->with('success','Salaries generated successfully');

}
}


