@extends('layouts.app')


@section('contenido')


<section class="hero-admin">

<div class="container">

<h1>
Nómina Cartug´s
</h1>

<p>
Control de pagos de empleados
</p>

</div>

</section>




<section class="seccion">


<div class="container">



<div class="d-flex justify-content-between mb-4">

@if(session('mensaje'))

<div class="alert alert-success">

{{ session('mensaje') }}

</div>

@endif


<h3>
Historial de nómina
</h3>


<a href="{{ route('admin.nomina.crear') }}"
class="btn btn-primary">

+ Generar nómina

</a>


</div>




<div class="table-responsive">


<table class="table table-hover table-bordered bg-white shadow">


<thead style="background:#0047AB;color:white">

<tr>

<th>
Empleado
</th>

<th>
Periodo
</th>

<th>
Salario base
</th>

<th>
Horas extra
</th>

<th>
Bonificaciones
</th>

<th>
Descuentos
</th>

<th>
Total pagar
</th>

<th>
Estado
</th>

<th>
Fecha pago
</th>

<th>
Acciones
</th>


</tr>

</thead>




<tbody>


@forelse($nominas as $nomina)


<tr>


<td>

{{ $nomina->empleado->nombre }}

</td>



<td>

{{ $nomina->periodo }}

</td>



<td>

${{ number_format($nomina->salario_base,0,',','.') }}

</td>



<td>

${{ number_format($nomina->horas_extra,0,',','.') }}

</td>



<td>

${{ number_format($nomina->bonificaciones,0,',','.') }}

</td>



<td>

${{ number_format($nomina->descuentos,0,',','.') }}

</td>



<td>

<strong>

${{ number_format($nomina->total_pagar,0,',','.') }}

</strong>

</td>




<td>


@if($nomina->estado=="Pagada")


<span class="badge bg-success">

Pagada

</span>


@else


<span class="badge bg-warning text-dark">

Pendiente

</span>


@endif


</td>




<td>


@if($nomina->fecha_pago)


{{ 
\Carbon\Carbon::parse($nomina->fecha_pago)
->format('d/m/Y')
}}


@else


-


@endif


</td>




<td>


@if($nomina->estado=="Pendiente")


<a href="{{ route('admin.nomina.pagar',$nomina->id) }}"
class="btn btn-success btn-sm">

💰 Pagar

</a>


@else


<span class="text-success">

✔ Pagada

</span>


@endif



</td>



</tr>



@empty


<tr>


<td colspan="10" class="text-center">


No existen registros de nómina


</td>


</tr>


@endforelse



</tbody>


</table>


</div>



</div>


</section>


@endsection