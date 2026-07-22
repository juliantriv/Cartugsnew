@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">

<h1>
Detalle Cotización
</h1>

<p>
Solicitud {{ $cotizacion->codigo }}
</p>

</div>

</section>




<section class="seccion">


<div class="container">


<div class="card card-cartugs shadow">


<div class="card-body p-5">



<div class="d-flex justify-content-between align-items-center">


<h2 class="titulo-cartugs">

{{ $cotizacion->codigo }}

</h2>



@if($cotizacion->estado=="Pendiente")

<span class="badge bg-warning text-dark">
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


</div>



<hr>



<h4 class="titulo-cartugs">
Información del cliente
</h4>



<div class="row">


<div class="col-md-6">


<p>
<strong>Nombre:</strong>

{{ $cotizacion->nombre }}

</p>


<p>
<strong>Teléfono:</strong>

{{ $cotizacion->telefono }}

</p>


</div>




<div class="col-md-6">


<p>
<strong>Correo:</strong>

{{ $cotizacion->correo }}

</p>


<p>
<strong>Fecha solicitud:</strong>

{{ $cotizacion->created_at->format('d/m/Y H:i') }}

</p>


</div>


</div>



<hr>



<h4 class="titulo-cartugs">
Información del servicio
</h4>



<p>

<strong>Tipo de servicio:</strong>

{{ $cotizacion->servicio }}

</p>



<p>

<strong>Vehículo:</strong>

{{ $cotizacion->vehiculo }}

</p>



<div class="row">


<div class="col-md-6">


<p>

<strong>Origen:</strong>

{{ $cotizacion->origen }}

</p>


</div>



<div class="col-md-6">


<p>

<strong>Destino:</strong>

{{ $cotizacion->destino }}

</p>


</div>


</div>



<p>

<strong>Observaciones:</strong>

</p>


<p>

{{ $cotizacion->observaciones }}

</p>



<hr>




<div class="mt-4">


<a href="/admin/cotizaciones/{{ $cotizacion->id }}/Aprobada"
class="btn btn-success">

✔ Aprobar

</a>



<a href="/admin/cotizaciones/{{ $cotizacion->id }}/Rechazada"
class="btn btn-danger">

✖ Rechazar

</a>



<a href="{{ route('admin.cotizaciones') }}"
class="btn btn-secondary">

Volver

</a>



</div>



</div>


</div>


</div>


</section>


@endsection