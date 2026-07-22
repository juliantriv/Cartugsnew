@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">

<h1>
Gestión de Empleados
</h1>

<p>
Administración del personal Cartug´s
</p>

</div>

</section>




<section class="seccion">


<div class="container">


<div class="d-flex justify-content-between mb-4">


<h3>
Empleados registrados
</h3>


<a href="{{ route('admin.empleados.crear') }}"
class="btn btn-primary">

+ Nuevo empleado

</a>


</div>





@if(session('mensaje'))

<div class="alert alert-success">

{{ session('mensaje') }}

</div>

@endif





<div class="table-responsive">


<table class="table table-hover table-bordered bg-white shadow">


<thead style="background:#0047AB;color:white">


<tr>


<th>
Cédula
</th>


<th>
Nombre
</th>


<th>
Cargo
</th>


<th>
Teléfono
</th>


<th>
Salario
</th>


<th>
Estado
</th>


<th>
Acciones
</th>


</tr>


</thead>




<tbody>


@foreach($empleados as $empleado)


<tr>


<td>

{{ $empleado->cedula }}

</td>


<td>

{{ $empleado->nombre }}

</td>


<td>

{{ $empleado->cargo }}

</td>


<td>

{{ $empleado->telefono }}

</td>


<td>

${{ number_format($empleado->salario,0,',','.') }}

</td>


<td>


@if($empleado->estado=="Activo")


<span class="badge bg-success">

Activo

</span>


@else


<span class="badge bg-danger">

Inactivo

</span>


@endif


</td>


<td>


<a href="{{ route('admin.empleados.editar',$empleado->id) }}"
class="btn btn-warning btn-sm">

Editar

</a>



<form method="POST"
action="{{ route('admin.empleados.eliminar',$empleado->id) }}"
style="display:inline">


@csrf

@method('DELETE')


<button class="btn btn-danger btn-sm"
onclick="return confirm('¿Eliminar empleado?')">

Eliminar

</button>


</form>


</td>


</tr>


@endforeach


</tbody>


</table>


</div>


</div>


</section>


@endsection