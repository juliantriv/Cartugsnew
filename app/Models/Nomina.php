<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Nomina extends Model
{


    protected $fillable = [

        'empleado_id',
        'periodo',
        'salario_base',
        'horas_extra',
        'bonificaciones',
        'descuentos',
        'total_pagar',
        'estado',
        'fecha_pago'

    ];



    public function empleado()
    {

        return $this->belongsTo(Empleado::class);

    }


}