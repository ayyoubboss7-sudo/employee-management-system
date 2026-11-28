<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Models\Employee;
use Illuminate\Http\Request;

class CongeController extends Controller
{

public function index()
{

$conges = Conge::with('employee')->latest()->get();

return view('rh.conges.index', compact('conges'));

}


public function approve($id)
{

$conge = Conge::findOrFail($id);

$conge->status = 'approved';

$conge->save();

return back()->with('success','Congé approuvé');

}


public function refuse($id)
{

$conge = Conge::findOrFail($id);

$conge->status = 'refused';

$conge->save();

return back()->with('success','Congé refusé');

}

}