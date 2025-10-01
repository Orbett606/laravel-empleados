<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;

// Definir la ruta raíz para redirigir a la lista de empleados
// Ruta protegida por middleware de autenticación
// Rutas para manejar empleados y perfil de usuario
// Las rutas de autenticación las maneja Laravel Breeze en routes/auth.php

Route::get('/', fn () => redirect('/empleados'));

Route::middleware(['auth'])->group(function () {
    Route::get('/empleados', [EmployeeController::class, 'index'])->name('empleados.index');
    Route::get('/empleados/{employee}', [EmployeeController::class, 'show'])->name('empleados.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Breeze ya lo hace en routes/auth.php



