@extends('layouts.public')


@section('contenido')


<section class="hero-cotizacion">


<div class="container text-center">


<h1>

Solicita tu Cotización

</h1>


<p>

Cuéntanos qué servicio necesitas.

</p>


</div>


</section>




<section class="seccion">


<div class="container">


<div class="card shadow card-cartugs">


<div class="card-body p-5">

<h3 class="titulo-cartugs mb-4 text-center">

Datos del servicio

</h3>


@if(session('mensaje'))

<div class="alert alert-success">

{{session('mensaje')}}

</div>

@endif




<form method="POST"
action="/cotizacion">


@csrf



<div class="row">


<div class="col-md-6 mb-3">


<label>
Nombre completo
</label>


<input type="text"
name="nombre"
class="form-control">


</div>



<div class="col-md-6 mb-3">


<label>
Teléfono
</label>


<input type="text"
name="telefono"
class="form-control">


</div>



<div class="col-md-6 mb-3">


<label>
Correo
</label>


<input type="email"
name="correo"
class="form-control">


</div>




<div class="col-md-6 mb-3">


<label>
Servicio
</label>


<select name="servicio"
class="form-control">


<option>
Grúa
</option>


<option>
Transporte especial
</option>


<option>
Asistencia vial
</option>


</select>


</div>





<div class="col-md-6 mb-3">


<label>
Vehículo
</label>


<input type="text"
name="vehiculo"
class="form-control">


</div>




<div class="col-md-6 mb-3">


<label>
Fecha requerida
</label>


<input type="date"
name="fecha"
class="form-control">


</div>




<div class="col-md-6 mb-3">


<label>
Lugar origen
</label>


<input type="text"
name="origen"
class="form-control">


</div>



<div class="col-md-6 mb-3">


<label>
Lugar destino
</label>


<input type="text"
name="destino"
class="form-control">


</div>




<div class="col-12 mb-3">


<label>
Observaciones
</label>


<textarea name="observaciones"
class="form-control"></textarea>


</div>



</div>


<button class="btn-cartugs w-100">

Enviar solicitud

</button>



</form>


</div>


</div>


</div>


</section>



@endsection