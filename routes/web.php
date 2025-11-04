<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran todas las rutas web de tu aplicación.
| Estas rutas son cargadas por el RouteServiceProvider dentro
| de un grupo que contiene el middleware "web".
|
*/

// 🏠 Página pública (welcome)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 🔒 Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {

    // 📊 Dashboard principal (solo para usuarios logueados y verificados)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['verified'])
        ->name('dashboard');

    // 👥 Gestión de empleados
    Route::resource('employees', EmployeeController::class);

    // 🏢 Gestión de departamentos
    Route::resource('departments', DepartmentController::class);

    // 👤 Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔐 Rutas de autenticación (login, register, etc.)
require __DIR__.'/auth.php';

