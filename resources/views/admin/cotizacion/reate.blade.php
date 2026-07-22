<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Cotizacion extends Model
{

    protected $table = 'cotizaciones';


    protected $fillable = [

        'codigo',
        'nombre',
        'telefono',
        'correo',
        'servicio',
        'vehiculo',
        'origen',
        'destino',
        'fecha',
        'observaciones',
        'estado'

    ];

}