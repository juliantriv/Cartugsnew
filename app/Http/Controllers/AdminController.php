<?php

namespace App\Http\Controllers;


class AdminController extends Controller
{


    public function index()
    {

        return view('admin.dashboard');

    }


    public function mostrar($id)
{

    $cotizacion = Cotizacion::findOrFail($id);


    return view(
        'admin.cotizaciones.detalle',
        compact('cotizacion')
    );

}


}