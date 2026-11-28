<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = User::with('role','employee');

    // FILTER ROLES (RH + EMPLOYEE)
    $query->whereHas('role', function($q){
        $q->whereIn('name', ['rh','employee']);
    });

    // SEARCH
    if($request->search){
        $query->where(function($q) use ($request){
            $q->where('name','like','%'.$request->search.'%')
              ->orWhere('email','like','%'.$request->search.'%');
        });
    }

    $users = $query->latest()->paginate(10)->withQueryString();

    return view('users.index', compact('users'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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


public function edit(User $user)
{
    $roles = Role::all();

    return view('users.edit', compact('user','roles'));
}

public function update(Request $request, User $user)
{
    $request->validate([
        'role_id' => 'required'
    ]);

    $user->update([
        'role_id' => $request->role_id
    ]);

    return redirect('/users')->with('success','Role updated');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
{
    
    if ($user->employee) {
        $user->employee->delete();
    }

  
    $user->delete();

    return redirect()->route('users.index')
        ->with('success', 'User deleted successfully');
}
}
