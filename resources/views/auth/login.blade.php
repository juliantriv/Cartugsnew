@extends('layouts.auth')


@section('contenido')


<section class="auth-container">


<div class="auth-card">


<div class="logo-admin">

🚛 CARTUG´S

</div>


<h3 class="auth-title mt-3">

Acceso Administrador

</h3>


<p class="text-center mb-4">

Sistema de gestión empresarial

</p>



<form method="POST" action="{{ route('login') }}">

@csrf



<div class="mb-3">


<label class="form-label">

Correo electrónico

</label>


<input 
type="email"
name="email"
class="form-control"
value="{{ old('email') }}"
required
autofocus>


</div>



<div class="mb-3">


<label class="form-label">

Contraseña

</label>


<input 
type="password"
name="password"
class="form-control"
required>


</div>



<div class="mb-3">


<label>

<input 
type="checkbox"
name="remember">

Recordarme

</label>


</div>



<button class="btn-admin">

Ingresar

</button>



</form>


</div>


</section>


@endsection