<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PayrollController;

Route::get('/', function () {
    return redirect('/payroll');
});

Route::get('/payroll', [PayrollController::class, 'index']);
Route::get('/payroll/create', [PayrollController::class, 'create']);
Route::post('/payroll/store', [PayrollController::class, 'store']);

Route::get('/payroll/edit/{id}', [PayrollController::class,'edit']);
Route::post('/payroll/update/{id}', [PayrollController::class, 'update']);

Route::delete('/payroll/{id}', [PayrollController::class, 'destroy'])->name('payroll.destroy');