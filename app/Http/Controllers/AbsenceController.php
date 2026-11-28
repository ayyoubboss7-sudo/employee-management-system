<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Absence;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
{

public function index()
{

$user = Auth::user();

if($user->role->name == 'employee'){
abort(403);
}

$absences = Absence::with('employee.user')->latest()->get();

return view('Admin.absence', compact('absences'));

}


public function destroy($id)
{

$absence = Absence::findOrFail($id);

$absence->delete();

return redirect()
->route('absences.index')
->with('success','Absence deleted successfully');

}


public function create()
{
$employees = Employee::has('user')->with('user')->get();

return view('Admin.absencecreate',compact('employees'));
}


public function store(Request $request)
{

$request->validate([
'employee_id'=>'required',
'date'=>'required|date',
'reason'=>'required'
]);

Absence::create([
'employee_id'=>$request->employee_id,
'date_absence'=>$request->date,
'reason'=>$request->reason,
'statut'=>'Absent'
]);

return redirect()
->route('absences.index')
->with('success','Absence added successfully');

}

}