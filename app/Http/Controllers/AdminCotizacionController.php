<?php

namespace App\Http\Controllers;


use App\Models\Cotizacion;
use Illuminate\Http\Request;


class AdminCotizacionController extends Controller
{


    /**
     * Listar cotizaciones
     */
    public function index(Request $request)
    {


        $query = Cotizacion::orderBy('created_at','desc');



        // Filtro por estado

        if($request->estado)
        {

            $query->where(
                'estado',
                $request->estado
            );

        }



        $cotizaciones = $query->get();



        return view(
            'admin.cotizaciones.index',
            compact('cotizaciones')
        );


    }



    /**
     * Ver detalle de una cotización
     */
    public function mostrar($id)
    {


        $cotizacion = Cotizacion::findOrFail($id);



        return view(
            'admin.cotizaciones.detalle',
            compact('cotizacion')
        );


    }




    /**
     * Cambiar estado
     */
    public function cambiarEstado($id,$estado)
    {


        $cotizacion = Cotizacion::findOrFail($id);



        $cotizacion->estado = $estado;



        $cotizacion->save();



        return back();


    }





    /**
     * Eliminar cotización
     */
    public function eliminar($id)
    {


        $cotizacion = Cotizacion::findOrFail($id);



        $cotizacion->delete();



        return back();


    }


}