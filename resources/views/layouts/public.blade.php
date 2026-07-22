<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Cartug´s Transporte y Grúas
</title>


@vite(['resources/css/app.css','resources/js/app.js'])


</head>


<body>



<nav class="navbar navbar-expand-lg navbar-dark"
style="background:#0047AB;">


<div class="container">



<a class="navbar-brand fw-bold d-flex align-items-center"
href="/">


<img src="/images/cartugs/logo-grua.png"
alt="Cartug´s"
style="height:45px;"
class="me-2">


<span>
CARTUG´S
</span>


</a>




<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#menu">


<span class="navbar-toggler-icon"></span>


</button>





<div class="collapse navbar-collapse"
id="menu">


<ul class="navbar-nav ms-auto align-items-center">



<li class="nav-item">

<a class="nav-link text-white"
href="/">

Inicio

</a>

</li>









<li class="nav-item">

<a class="nav-link text-white"
href="/cotizacion">

Cotizar

</a>

</li>




<li class="nav-item ms-3">


<a class="btn btn-light"
href="{{ route('login') }}">


🔐 Administrador


</a>


</li>



</ul>



</div>



</div>


</nav>






<main>

@yield('contenido')

</main>






<footer class="text-white"
style="background:#003366;">


<div class="container py-5">


<div class="row">



<div class="col-md-4">


<h4>

🚛 CARTUG´S

</h4>


<p>

Transporte y Servicio de Grúas

</p>


</div>




<div class="col-md-4">


<h5>

Servicios

</h5>


<p>

✔ Servicio de grúas

</p>


<p>

✔ Transporte especial

</p>


<p>

✔ Asistencia vial

</p>


</div>




<div class="col-md-4">


<h5>

Contacto

</h5>


<p>

📞 Atención 24/7

</p>


<p>

📍 Colombia

</p>


</div>




</div>


<hr>



<p class="text-center mb-0">


© {{ date('Y') }} Cartug´s Transporte y Grúas


</p>



</div>


</footer>






<a href="https://wa.me/57XXXXXXXXXX"
target="_blank"
class="whatsapp">


💬


</a>





</body>

</html>