<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\Cotizacion;



class CotizacionController extends Controller
{


public function crear()
{

return view('cotizaciones.crear');

}



public function guardar(Request $request)
{


$request->validate([


'nombre'=>'required',

'telefono'=>'required',

'servicio'=>'required',

'vehiculo'=>'required',

'origen'=>'required',

'destino'=>'required',

'fecha'=>'required'


]);



$cotizacion = Cotizacion::create([

'codigo'=>'CART-'.str_pad(
    Cotizacion::count()+1,
    5,
    '0',
    STR_PAD_LEFT
),


'nombre'=>$request->nombre,

'telefono'=>$request->telefono,

'correo'=>$request->correo,

'servicio'=>$request->servicio,

'vehiculo'=>$request->vehiculo,

'origen'=>$request->origen,

'destino'=>$request->destino,

'fecha'=>$request->fecha,

'observaciones'=>$request->observaciones


]);



return redirect('/cotizacion')->with('mensaje','Solicitud enviada correctamente. Código: '.$cotizacion->codigo);


}


}