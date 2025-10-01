<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/ejemplo.json');   // C:\xampp\htdocs\empleados2\storage\app\ejemplo.json
        $this->command->line('Ruta buscada: ' . $path); // debug opcional
        \App\Models\Employee::factory(10)->create();



        if (!file_exists($path)) {
            $this->command->warn("⚠️ No se encontró: {$path}");
            return;
        }

        $json = file_get_contents($path);
        $data = json_decode($json, true);

        if (!is_array($data)) {
            $this->command->error(" JSON inválido en {$path}");
            return;
        }

        foreach ($data as $row) {
            Employee::updateOrCreate(
                ['correo' => $row['correo']], // <- usa tus claves en español
                [
                    'nombre'      => $row['nombre'] ?? '',
                    'telefono'    => $row['telefono'] ?? null,
                    'direccion'   => $row['direccion'] ?? null,
                    'cargo'       => $row['cargo'] ?? null,
                    'salario'     => $row['salario'] ?? 0,
                    'habilidades' => $row['habilidades'] ?? [],
                ]
            );
        }

        $this->command->info('✅ Empleados cargados correctamente desde ejemplo.json');
    }
}
