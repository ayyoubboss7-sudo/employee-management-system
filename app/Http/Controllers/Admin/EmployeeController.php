<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{

$query = Employee::query();

if($request->search){

$query->where(function($q) use ($request){

$q->where('nom','like','%'.$request->search.'%')
  ->orWhere('prenom','like','%'.$request->search.'%')
  ->orWhere('email','like','%'.$request->search.'%')
  ->orWhere('matricule','like','%'.$request->search.'%');

});

}

if($request->poste){

$query->where('poste',$request->poste);

}

$employees=$query->latest()->paginate(10)->withQueryString();

return view('Admin.index', compact('employees'));

}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:employees,email|unique:users,email',
        'telephone' => 'nullable|string|max:20',
        'poste' => 'required|string|max:100',
        'date_embauche' => 'required|date',
        'salaire_base' => 'required|numeric|min:0',
    ]);

    //  GENERATE MATRICULE
    $last = Employee::orderBy('id','desc')->first();

    if($last){
        $number = intval(substr($last->matricule,3)) + 1;
    }else{
        $number = 1;
    }

    $matricule = 'EMP'.str_pad($number,3,'0',STR_PAD_LEFT);

    //  CREATE EMPLOYEE
    $employee = Employee::create([
        'matricule' => $matricule,
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'telephone' => $request->telephone,
        'poste' => $request->poste,
        'date_embauche' => $request->date_embauche,
        'salaire_base' => $request->salaire_base,
    ]);

    //  ROLE employee
    $role = Role::firstOrCreate(['name' => 'employee']);

    //  CREATE USER
    User::create([
        'name' => $request->nom.' '.$request->prenom,
        'email' => $request->email,
        'password' => Hash::make('12345678'),
        'role_id' => $role->id,
        'employee_id' => $employee->id,
    ]);

    return redirect()->route('employees.index')
    ->with('success','Employee + User créé avec succès');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
        {
        return view('Admin.edit', compact('employee'));
        }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Employee $employee)
{

$request->validate([
'nom' => 'required',
'prenom' => 'required',
'email' => 'required|email',
'poste' => 'required',
]);

$employee->update([
'nom' => $request->nom,
'prenom' => $request->prenom,
'email' => $request->email,
'telephone' => $request->telephone,
'poste' => $request->poste,
'date_embauche' => $request->date_embauche,
'salaire_base' => $request->salaire_base,
]);

return redirect()->route('employees.index')
->with('success','Employee updated successfully');

}

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Employee $employee)
{

    $employee->delete();

    return redirect()->route('employees.index')
    ->with('success','Employee deleted successfully');

}
}
