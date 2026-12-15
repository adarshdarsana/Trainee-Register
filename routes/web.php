<?php

use App\Http\Controllers\EmployeeTrainingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('employees.index');
});

Route::resource('employees', EmployeeTrainingController::class);
