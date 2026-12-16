<?php

use App\Http\Controllers\EmployeeTrainingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
/**
     * config:cache clear
     * */
    Route::get('/clear-cache', function() {
        $exitCode = Artisan::call('config:cache');
        return 'DONE'; //Return anything
    });
    Route::get('/route-clear', function() {
        $exitCode = Artisan::call('route:clear');
        return 'DONE'; //Return anything
    });
    Route::get('/route-cache', function() {
        $exitCode = Artisan::call('route:cache');
        return 'DONE'; //Return anything
    });
    Route::get('/cache-clear', function() {
        $exitCode = Artisan::call('cache:clear');
        return 'DONE'; //Return anything
    });
    Route::get('/config-clear', function() {
        $exitCode = Artisan::call('config:clear');
        return 'DONE'; //Return anything
    });
    /**
     * storage:link
     */
    Route::get('/linkstorage', function () {
        $exitCode = Artisan::call('storage:link', [] );
        return 'DONE';
    });
Route::get('/', function () {
    return redirect()->route('employees.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('employees.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('employees', EmployeeTrainingController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
