<!DOCTYPE html>

<html lang="es">


<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Cartug´s | Transporte y Grúas
</title>


@vite([
'resources/css/app.css',
'resources/js/app.js'
])


</head>



<body>



@include('layouts.navigation')



@yield('contenido')



<footer class="footer-cartugs text-center">


<h5>
Cartug´s Transporte y Grúas
</h5>


<p>
Servicio seguro y confiable
</p>


</footer>



</body>


</html>