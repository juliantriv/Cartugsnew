<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Cartug´s Administrador
</title>


@vite(['resources/css/app.css','resources/js/app.js'])


</head>


<body>


<div class="auth-page">


@yield('contenido')


</div>



<footer class="text-center text-white p-4"
style="background:#003366;">


Cartug´s Transporte y Grúas


</footer>



</body>

</html>