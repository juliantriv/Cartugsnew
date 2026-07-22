<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Empleado extends Model
{

    

    protected $fillable = [

        'cedula',
        'nombre',
        'cargo',
        'telefono',
        'salario',
        'fecha_ingreso',
        'estado'

    ];

    public function nominas()
    {

        return $this->hasMany(Nomina::class);

    }


}

