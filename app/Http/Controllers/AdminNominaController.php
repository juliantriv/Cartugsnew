<?php

namespace App\Http\Controllers;


use App\Models\Nomina;
use App\Models\Empleado;
use Illuminate\Http\Request;



class AdminNominaController extends Controller
{


    public function index()
    {


        $nominas = Nomina::with('empleado')
        ->orderBy('created_at','desc')
        ->get();



        return view(
            'admin.nomina.index',
            compact('nominas')
        );


    }



    public function crear()
    {


        $empleados = Empleado::where(
            'estado',
            'Activo'
        )->get();



        return view(
            'admin.nomina.crear',
            compact('empleados')
        );


    }



    public function guardar(Request $request)
    {

        $request->validate([

            'empleado_id'=>'required',
            'periodo'=>'required',
            'salario_base'=>'required'

        ]);

    

    



    $total = 
        $request->salario_base
        + $request->horas_extra
        + $request->bonificaciones
        - $request->descuentos;



    Nomina::create([


        'empleado_id'=>$request->empleado_id,


        'periodo'=>$request->periodo,


        'salario_base'=>$request->salario_base,


        'horas_extra'=>$request->horas_extra ?? 0,


        'bonificaciones'=>$request->bonificaciones ?? 0,


        'descuentos'=>$request->descuentos ?? 0,


        'total_pagar'=>$total,


        'estado'=>'Pendiente'


    ]);

    

    



    return redirect()

        ->route('admin.nomina')

        ->with(
            'mensaje',
            'Nómina creada correctamente'
        );


    


    }

        public function pagar($id)
    {

        $nomina = Nomina::findOrFail($id);


        $nomina->estado = "Pagada";


        $nomina->fecha_pago = now();


        $nomina->save();



        return back()

        ->with(
            'mensaje',
            'Nómina marcada como pagada'
        );
    }


}