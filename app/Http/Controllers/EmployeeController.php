<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EmployeeController extends Controller
{
public function index(Request $request)
{
    $q     = $request->query('q');
    $email = $request->query('email'); // buscar por correo
    $min   = $request->query('min');
    $max   = $request->query('max');
    $cargo = $request->query('cargo');
    $sort  = $request->query('sort', 'nombre'); // o 'salario'
    $dir   = $request->query('dir', 'asc');     // 'asc' | 'desc'

    // Construir la consulta con filtros y ordenamiento
    // Usamos when() para aplicar filtros condicionales
    // Validamos sort y dir para evitar inyecciones SQL

    $query = \App\Models\Employee::query()
        ->when($q, fn($qq) =>
            $qq->where(fn($w) =>
                $w->where('nombre', 'like', "%{$q}%")
                  ->orWhere('correo', 'like', "%{$q}%")
            )
        )
        ->when($email, fn($qq) => $qq->where('correo', 'like', "%{$email}%"))
        ->when(is_numeric($min), fn($qq) => $qq->where('salario', '>=', (float)$min))
        ->when(is_numeric($max), fn($qq) => $qq->where('salario', '<=', (float)$max))
        ->when($cargo, fn($qq) => $qq->where('cargo', $cargo))
        ->orderBy(in_array($sort, ['nombre','correo','cargo','salario']) ? $sort : 'nombre',
                  $dir === 'desc' ? 'desc' : 'asc');

    // Paginación con 10 empleados por página
    // también mantenemos los parámetros de consulta en los enlaces de paginación
    $employees = $query->paginate(10)->withQueryString();

    $cargos = \App\Models\Employee::query()
        ->whereNotNull('cargo')
        ->distinct()
        ->orderBy('cargo')
        ->pluck('cargo');

    return \Inertia\Inertia::render('Employees/Index', [
        'employees' => $employees,
        'filters'   => compact('q','email','min','max','cargo','sort','dir'),
        'cargos'    => $cargos,
    ]);
}

    // create, store, show, edit, update, destroy
    // para manejar empleados y sus habilidades y direcciones como arrays JSON en la base de datos
    //con el fin de simplificar el ejemplo
    public function create()
    {
        return Inertia::render('Employees/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:100'],
            'correo' => ['required','email','max:150','unique:employees,correo'],
            'telefono' => ['nullable','string','max:50'],
            'direccion' => ['nullable','array'],
            'cargo' => ['nullable','string','max:100'],
            'salario' => ['required','numeric','min:0'],
            'habilidades' => ['nullable','array'],
        ]);

        Employee::create($data);

        return redirect()->route('empleados.index')->with('success','Empleado creado');
    }

    //este sinifica que el empleado ya existe y lo inyecta automáticamente
    // en la función show usando route model binding

    public function show(Employee $employee)
    {
        return Inertia::render('Employees/Show', ['employee' => $employee]);
    }

    public function edit(Employee $employee)
    {
        return Inertia::render('Employees/Edit', ['employee' => $employee]);
    }

    /**
     * actualiza un empleado existente con los datos proporcionados en la solicitud.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Employee $employee
     * @return \Illuminate\Http\RedirectResponse
     *
     * Expected input:
     * - habilidades: array|null, list of skills for the employee 
     * - direccion: array|null, address details for the employee //para habilidades y direccion que hacen falta en el modelo por defecto son nulos
     */
    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:100'],
            'correo' => ['required','email','max:150',"unique:employees,correo,{$employee->id}"],
            'telefono' => ['nullable','string','max:50'],
            'direccion' => ['nullable','array'],
            'cargo' => ['nullable','string','max:100'],
            'salario' => ['required','numeric','min:0'],
            'habilidades' => ['nullable','array'],
        ]);

        $employee->update($data);

        return redirect()->route('empleados.show', $employee)->with('success','Empleado actualizado');
    }
    //este funciona igual que show y edit
    // pero elimina el empleado
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('empleados.index')->with('success','Empleado eliminado');
    }

    
}
