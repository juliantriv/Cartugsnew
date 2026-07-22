<?php

namespace App\Http\Controllers;


use App\Models\Empleado;
use Illuminate\Http\Request;


class AdminEmpleadoController extends Controller
{


    public function index()
    {

        $empleados = Empleado::orderBy('nombre')
        ->get();


        return view(
            'admin.empleados.index',
            compact('empleados')
        );

    }




    public function crear()
    {

        return view(
            'admin.empleados.crear'
        );

    }





    public function guardar(Request $request)
    {


        $request->validate([

            'cedula'=>'required',
            'nombre'=>'required',
            'cargo'=>'required',
            'salario'=>'required',
            'fecha_ingreso'=>'required'

        ]);



        Empleado::create($request->all());



        return redirect()
        ->route('admin.empleados')
        ->with(
            'mensaje',
            'Empleado creado correctamente'
        );


    }



    // Mostrar formulario editar

    public function editar($id)
    {

        $empleado = Empleado::findOrFail($id);


        return view(
            'admin.empleados.editar',
            compact('empleado')
        );

    }




    // Actualizar empleado

    public function actualizar(Request $request,$id)
    {


        $empleado = Empleado::findOrFail($id);


        $empleado->update(
            $request->all()
        );


        return redirect()
        ->route('admin.empleados')
        ->with(
            'mensaje',
            'Empleado actualizado correctamente'
        );


    }




    // Eliminar empleado

    public function eliminar($id)
    {

        $empleado = Empleado::findOrFail($id);


        $empleado->delete();


        return back()
        ->with(
            'mensaje',
            'Empleado eliminado'
        );

    }


}