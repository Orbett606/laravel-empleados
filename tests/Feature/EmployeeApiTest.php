<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function filters_employees_by_salary_range(): void
    {
        Employee::factory()->create(['salario' => 1000000]);
        Employee::factory()->create(['salario' => 2000000]);
        Employee::factory()->create(['salario' => 3000000]);

        $res = $this->getJson('/api/empleados?min=1500000&max=2500000');

        $res->assertOk()
            ->assertJsonFragment(['count' => 1]); // solo el de 2000000
    }
}
