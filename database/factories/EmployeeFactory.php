<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'      => $this->faker->name(),
            'correo'      => $this->faker->unique()->safeEmail(),
            'telefono'    => $this->faker->optional()->e164PhoneNumber(),
            'direccion'   => ['street' => $this->faker->streetAddress(), 'city' => $this->faker->city(), 'country' => $this->faker->country()],
            'cargo'       => $this->faker->jobTitle(),
            'salario'     => $this->faker->numberBetween(900, 5000),
            'habilidades' => $this->faker->randomElements(['Laravel','Vue','MySQL','Inertia','PHP','JS'], 3),
        ];
    }
}
