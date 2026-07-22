@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">


<h1>
Panel Administrativo Cartug´s
</h1>


<p>
Gestión interna de transporte y grúas
</p>


</div>

</section>


<section class="seccion">

<div class="container">


<div class="row">


<!-- COTIZACIONES -->

<div class="col-md-3 mb-4">

<a href="{{ route('admin.cotizaciones') }}"
class="text-decoration-none text-dark">


<div class="dashboard-card text-center">


<h2>
📋
</h2>


<h5>
Cotizaciones
</h5>


<p>
Gestionar solicitudes
</p>


</div>


</a>

</div>




<!-- EMPLEADOS -->

<div class="col-md-3 mb-4">

<a href="{{ route('admin.empleados') }}"
class="text-decoration-none text-dark">


<div class="dashboard-card text-center">


<h2>
👨‍🔧
</h2>


<h5>
Empleados
</h5>


<p>
Administrar personal
</p>


</div>


</a>

</div>




<!-- NOMINA -->

<!-- NOMINA -->

<div class="col-md-3 mb-4">

<a href="{{ route('admin.nomina') }}"
class="text-decoration-none text-dark">


<div class="dashboard-card text-center">


<h2>
💰
</h2>


<h5>
Nómina
</h5>


<p>
Control de pagos de empleados
</p>


</div>


</a>

</div>

<!-- REPORTES -->

<div class="col-md-3 mb-4">

<a href="{{ route('admin.reportes') }}"
class="text-decoration-none text-dark">


<div class="dashboard-card text-center">


<h2>
📊
</h2>


<h5>
Reportes
</h5>


<p>
Indicadores
</p>


</div>


</a>

</div>



</div>


</div>

</section>


@endsection