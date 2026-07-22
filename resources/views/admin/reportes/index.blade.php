@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">


<h1>
Panel Gerencial Cartug´s
</h1>


<p>
Indicadores administrativos
</p>


</div>

</section>




<section class="seccion">


<div class="container">


<div class="row">


<div class="col-md-3 mb-4">

<div class="dashboard-card text-center">


<h2>
👨‍🔧
</h2>


<h5>
Empleados activos
</h5>


<h3>
{{ $empleados }}
</h3>


</div>

</div>




<div class="col-md-3 mb-4">

<div class="dashboard-card text-center">


<h2>
📋
</h2>


<h5>
Cotizaciones
</h5>


<h3>
{{ $cotizaciones }}
</h3>


</div>

</div>




<div class="col-md-3 mb-4">

<div class="dashboard-card text-center">


<h2>
⏳
</h2>


<h5>
Pendientes
</h5>


<h3>
{{ $pendientes }}
</h3>


</div>

</div>




<div class="col-md-3 mb-4">

<div class="dashboard-card text-center">


<h2>
💰
</h2>


<h5>
Costo nómina
</h5>


<h3>

${{ number_format($nomina,0,',','.') }}

</h3>


</div>

</div>



</div>


<hr>



<div class="row mt-4">


<div class="col-md-6">


<div class="dashboard-card">


<h4>
Estado de cotizaciones
</h4>


<p>
✔ Aprobadas:
{{ $aprobadas }}
</p>


<p>
⏳ Pendientes:
{{ $pendientes }}
</p>


<p>
✖ Rechazadas:
{{ $rechazadas }}
</p>


</div>


</div>



<div class="col-md-6">


<div class="dashboard-card">


<h4>
Resumen financiero
</h4>


<p>
Costo acumulado nómina:
</p>


<h3>

${{ number_format($nomina,0,',','.') }}

</h3>


</div>


</div>



</div>



</div>


</section>


@endsection