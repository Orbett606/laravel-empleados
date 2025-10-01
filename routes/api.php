<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeApiController;

// La ruta ya se sirve bajo /api automáticamente
// Ruta para obtener empleados filtrados por rango de salario
// Ejemplo: /api/empleados?min=30000&max=60000
// Responde con JSON

Route::get('/empleados', [EmployeeApiController::class, 'bySalaryRange'])
    ->name('api.empleados.bySalaryRange');
