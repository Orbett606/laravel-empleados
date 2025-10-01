<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;

// Controlador API para manejar solicitudes relacionadas con empleados
// Actualmente solo tiene un método para filtrar empleados por rango de salario
// y devolver los resultados en formato JSON
// Se puede expandir con más métodos según sea necesario

class EmployeeApiController extends Controller
{
    public function bySalaryRange(Request $request)
    {
        $min = $request->query('min', 0);
        $max = $request->query('max', INF);

        $query = Employee::query()
            ->when(is_numeric($min), fn($q) => $q->where('salario', '>=', $min))
            ->when(is_numeric($max) && $max < INF, fn($q) => $q->where('salario', '<=', $max));

        return response()->json([
            'count' => $query->count(),
            'data'  => $query->get(['id', 'nombre', 'correo', 'cargo', 'salario']),
        ]);
    }
}
