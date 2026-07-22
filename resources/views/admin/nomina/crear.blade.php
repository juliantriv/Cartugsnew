@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">

<h1>
Generar Nómina
</h1>

</div>

</section>




<section class="seccion">


<div class="container">


<div class="card shadow card-cartugs">


<div class="card-body p-5">



<form method="POST"
action="{{ route('admin.nomina.guardar') }}">


@csrf



<div class="mb-3">


<label>
Empleado
</label>


<select class="form-control"
name="empleado_id">


@foreach($empleados as $empleado)


<option value="{{ $empleado->id }}">


{{ $empleado->nombre }}
-
{{ $empleado->cargo }}


</option>


@endforeach


</select>


</div>



<div class="mb-3">


<label>
Periodo
</label>


<input type="month"
name="periodo"
class="form-control">


</div>



<div class="mb-3">


<label>
Salario base
</label>


<input type="number"
name="salario_base"
class="form-control">


</div>



<div class="mb-3">


<label>
Horas extra
</label>


<input type="number"
name="horas_extra"
class="form-control"
value="0">


</div>




<div class="mb-3">


<label>
Bonificaciones
</label>


<input type="number"
name="bonificaciones"
class="form-control"
value="0">


</div>




<div class="mb-3">


<label>
Descuentos
</label>


<input type="number"
name="descuentos"
class="form-control"
value="0">


</div>




<button class="btn btn-primary">

Guardar nómina

</button>



</form>



</div>


</div>


</div>


</section>


@endsection