<?php

use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RH\DashboardController as RHDashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::get('/rh/dashboard', [RHDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('rh.dashboard');
//conger:
Route::resource('conges', CongeController::class);
Route::post('conges/{id}/accept', [CongeController::class, 'accept'])->name('conges.accept');
Route::post('conges/{id}/refuse', [CongeController::class, 'refuse'])->name('conges.refuse');
Route::middleware(['auth'])->group(function () {
    Route::resource('conges', CongeController::class);
    Route::get('/conges/create', [CongeController::class, 'create'])->name('conges.create');
    Route::post('/conges', [CongeController::class, 'store'])->name('conges.store');
});

//absence:
Route::middleware(['auth'])->group(function () {
    Route::resource('absences', AbsenceController::class);
    // Liste + show + edit + update
    Route::get('absences', [AbsenceController::class, 'index'])->name('absences.index');
    Route::get('absences/{absence}', [AbsenceController::class, 'show'])->name('absences.show');     // Voir
    Route::get('absences/{absence}/edit', [AbsenceController::class, 'edit'])->name('absences.edit'); // Modifier
    Route::put('/absences/{id}', [AbsenceController::class, 'update'])->name('absences.update'); // Sauvegarder modifications

    // Delete
    Route::delete('absences/{absence}', [AbsenceController::class, 'destroy'])->name('absences.destroy');

    // Ajouter Absence
    Route::get('absences/create', [AbsenceController::class, 'create'])->name('absences.create');
    Route::post('absences', [AbsenceController::class, 'store'])->name('absences.store');

    // RH actions: accept / refuse
    Route::post('absences/{absence}/accept', [AbsenceController::class, 'accept'])->name('absences.accept');
    Route::post('absences/{absence}/refuse', [AbsenceController::class, 'refuse'])->name('absences.refuse');
});


// Enregistrer Absence
Route::post('admin/absences', [AbsenceController::class, 'store'])
    ->name('absences.store');



Route::get('/conges/{conge}', [CongeController::class, 'show'])->name('conges.show');
Route::get('/conges/{conge}/edit', [CongeController::class, 'edit'])->name('conges.edit');
Route::put('/conges/{conge}', [CongeController::class, 'update'])->name('conges.update');


Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('employees', EmployeeController::class)->names([
        'index' => 'employees.index',
        'create' => 'employees.create',
        'store' => 'employees.store',
        'show' => 'employees.show',
        'edit' => 'employees.edit',
        'update' => 'employees.update',
        'destroy' => 'employees.destroy',
    ]);
    Route::resource('users', UserController::class);
});
Route::get('/employee/dashboard', [EmployeeDashboardController::class, 'index'])
    ->name('employee.dashboard');
Route::resource('salaires', SalaryController::class);
Route::post('/salaires/generate', [SalaryController::class, 'generate'])
    ->name('salaires.generate');
Route::get('/employee/salaire', [EmployeeDashboardController::class, 'salary'])
    ->name('employee.salary');
Route::get('/employee/absences', [EmployeeDashboardController::class,'absences'])
->name('employee.absences');
Route::get('/employee/conges', [EmployeeDashboardController::class,'conges'])
->name('employee.conges'); 

Route::get('/employee/conges/request', [EmployeeDashboardController::class,'requestLeave'])
->name('employee.conges.request');

Route::post('/employee/conges/store', [EmployeeDashboardController::class,'storeLeave'])
->name('employee.conges.store');

Route::get('/conges',[CongeController::class,'index'])->name('conges.index');

Route::post('/conges/{id}/approve',[CongeController::class,'approve'])->name('conges.approve');

Route::post('/conges/{id}/refuse',[CongeController::class,'refuse'])->name('conges.refuse');

Route::middleware(['auth'])->group(function(){

Route::get('/absences',[AbsenceController::class,'index'])->name('absences.index');

Route::delete('/absences/{id}',[AbsenceController::class,'destroy'])->name('absences.delete');

});
Route::get('/absences/create',[AbsenceController::class,'create'])->name('absences.create');
Route::post('/absences/store',[AbsenceController::class,'store'])->name('absences.store');

require __DIR__ . '/auth.php';
