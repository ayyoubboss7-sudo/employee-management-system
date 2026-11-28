<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Conge;
use App\Models\Absence;
use App\Models\Salaire;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index()
    {

        $employees = Employee::count();
        $conges = Conge::count();
        $absences = Absence::count();
        $salaires = Salaire::count();

        $latestEmployees = Employee::latest()->take(5)->get();
        $absentsToday = Absence::whereDate('date_absence', Carbon::today())
        ->with('employee')
        ->get();

        $pendingConges = Conge::where('statut','en_attente')
        ->with('employee')
        ->take(5)
        ->get();

        return view('dashboard',compact(
        'employees',
        'conges',
        'absences',
        'salaires',
        'latestEmployees',
        'pendingConges',
        'absentsToday'
        ));
    }
}
