<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\Conge;
use App\Models\Salaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    // Dashboard Employee
  public function index()
{
    $user = Auth::user();
    $employeeId = $user->employee_id;

    // Stats
    $conges = Conge::where('employee_id', $employeeId)->count();
    $absences = Absence::where('employee_id', $employeeId)->count();

    $congesEnAttente = Conge::where('employee_id', $employeeId)
        ->where('status', 'pending')
        ->count();

    // List des congés
    $mesConges = Conge::where('employee_id', $employeeId)
        ->latest()
        ->get();

    // Salaire
    $salaire = Salaire::where('employee_id', $employeeId)
        ->latest()
        ->first();

    // Chart absences par mois
    $months = [];
    $absenceData = [];

    for ($i = 1; $i <= 12; $i++) {
        $months[] = date('F', mktime(0, 0, 0, $i, 1)); // Jan, Feb...
        $absenceData[] = Absence::where('employee_id', $employeeId)
            ->whereMonth('created_at', $i)
            ->count();
    }

    return view('employee.dashboard', compact(
        'conges',
        'absences',
        'congesEnAttente',
        'mesConges',
        'salaire',
        'months',
        'absenceData'
    ));
}


    // Mes Absences
    public function absences()
    {

        $user = Auth::user();

        $absences = Absence::where('employee_id',$user->employee_id)
        ->latest()
        ->get();

        return view('employee.absences',compact('absences'));

    }


    // Mes Congés
    public function conges()
    {

        $user = Auth::user();

        $conges = Conge::where('employee_id',$user->employee_id)
        ->latest()
        ->get();

        return view('employee.conges',compact('conges'));

    }


    // Page Demande Congé
    public function requestLeave()
    {
        return view('employee.request_conge');
    }


    // Enregistrer Demande Congé
    public function storeLeave(Request $request)
    {

        $request->validate([
    'date_debut' => 'required|date',
    'date_fin' => 'required|date',
    'type_conge' => 'required',
    'reason' => 'required'
]);

      Conge::create([
    'employee_id' => Auth::user()->employee_id,
    'date_debut' => $request->date_debut,
    'date_fin' => $request->date_fin,
    'type_conge' => $request->type_conge,
    'reason' => $request->reason,
    'status' => 'pending'
]);

        return redirect()
        ->route('employee.conges')
        ->with('success','Leave request sent successfully');

    }
public function salary()
{

$user = Auth::user();
$salaires = Salaire::where('employee_id',$user->employee_id)
->latest()
->get();

return view('employee.salary',compact('salaires'));

}

}
