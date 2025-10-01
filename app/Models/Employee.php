<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre','correo','telefono','direccion','cargo','salario','habilidades'
    ];

    protected $casts = [
        'direccion' => 'array',
        'habilidades' => 'array',
        'salario' => 'decimal:2',
    ];
}
