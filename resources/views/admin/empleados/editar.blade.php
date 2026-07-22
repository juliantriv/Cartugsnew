@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">

<h1>
Editar Empleado
</h1>

</div>

</section>




<section class="seccion">


<div class="container">


<div class="card shadow card-cartugs">


<div class="card-body p-5">


<form method="POST"
action="{{ route('admin.empleados.actualizar',$empleado->id) }}">


@csrf
@method('PUT')



<div class="row">



<div class="col-md-6 mb-3">


<label>
Cédula
</label>


<input 
type="text"
name="cedula"
class="form-control"
required>


</div>





<div class="col-md-6 mb-3">


<label>
Nombre completo
</label>


<input 
type="text"
name="nombre"
class="form-control"
required>


</div>





<div class="col-md-6 mb-3">


<label>
Cargo
</label>


<input 
type="text"
name="cargo"
class="form-control"
placeholder="Conductor, operador, administrativo..."
required>


</div>





<div class="col-md-6 mb-3">


<label>
Teléfono
</label>


<input 
type="text"
name="telefono"
class="form-control">


</div>





<div class="col-md-6 mb-3">


<label>
Salario
</label>


<input 
type="number"
name="salario"
class="form-control"
required>


</div>





<div class="col-md-6 mb-3">


<label>
Fecha ingreso
</label>


<input 
type="date"
name="fecha_ingreso"
class="form-control"
required>


</div>




<div class="col-md-6 mb-3">


<label>
Estado
</label>


<select name="estado"
class="form-control">


<option value="Activo">
Activo
</option>


<option value="Inactivo">
Inactivo
</option>


</select>


</div>



</div>




<button class="btn btn-primary">

Guardar empleado

</button>



<a href="{{ route('admin.empleados') }}"
class="btn btn-secondary">

Cancelar

</a>



</form>



</div>


</div>


</div>


</section>


@endsection