<?php

namespace App\Http\Controllers;


use App\Models\Empleado;
use App\Models\Cotizacion;
use App\Models\Nomina;


class AdminReporteController extends Controller
{


    public function index()
    {


        // Empleados activos

        $empleados = Empleado::where(
            'estado',
            'Activo'
        )->count();



        // Total cotizaciones

        $cotizaciones = Cotizacion::count();



        // Estados cotizaciones

        $pendientes = Cotizacion::where(
            'estado',
            'Pendiente'
        )->count();



        $aprobadas = Cotizacion::where(
            'estado',
            'Aprobada'
        )->count();



        $rechazadas = Cotizacion::where(
            'estado',
            'Rechazada'
        )->count();



        // Total nómina

        $nomina = Nomina::sum(
            'total_pagar'
        );



        return view(
            'admin.reportes.index',
            compact(
                'empleados',
                'cotizaciones',
                'pendientes',
                'aprobadas',
                'rechazadas',
                'nomina'
            )
        );


    }


}