@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">

<h1>
Cotizaciones Recibidas
</h1>

<form method="GET"
class="mb-4">


<select name="estado"
class="form-control"
onchange="this.form.submit()">


<option value="">
Todas las cotizaciones
</option>


<option value="Pendiente">
Pendientes
</option>


<option value="Aprobada">
Aprobadas
</option>


<option value="Rechazada">
Rechazadas
</option>


</select>


</form>

<p>
Solicitudes enviadas por clientes
</p>

</div>

</section>



<section class="seccion">


<div class="container">


<div class="table-responsive">


<table class="table table-hover table-bordered bg-white shadow">


<thead style="background:#0047AB;color:white">


<tr>

<th>Código</th>

<th>Cliente</th>

<th>Servicio</th>

<th>Vehículo</th>

<th>Estado</th>

<th>Fecha</th>

<th>Acciones</th>

</tr>


</thead>



<tbody>


@foreach($cotizaciones as $cotizacion)


<tr>


<td>

{{ $cotizacion->codigo }}

</td>


<td>

{{ $cotizacion->nombre }}

<br>

{{ $cotizacion->telefono }}

</td>


<td>

{{ $cotizacion->servicio }}

</td>


<td>

{{ $cotizacion->vehiculo }}

</td>



<td>


@if($cotizacion->estado=="Pendiente")

<span class="badge bg-warning">

Pendiente

</span>

@elseif($cotizacion->estado=="Aprobada")

<span class="badge bg-success">

Aprobada

</span>


@else

<span class="badge bg-danger">

Rechazada

</span>


@endif


</td>

<td>


<a href="{{ route('admin.cotizaciones.detalle',$cotizacion->id) }}"
class="btn btn-primary btn-sm mb-1">

👁 Ver

</a>



<a href="/admin/cotizaciones/{{ $cotizacion->id }}/Aprobada"
class="btn btn-success btn-sm mb-1">

✔ Aprobar

</a>



<a href="/admin/cotizaciones/{{ $cotizacion->id }}/Rechazada"
class="btn btn-danger btn-sm mb-1">

✖ Rechazar

</a>


</td>


</tr>


@endforeach


</tbody>


</table>


</div>


</div>


</section>


@endsection