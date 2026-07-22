<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminCotizacionController;
use App\Http\Controllers\AdminEmpleadoController;
use App\Http\Controllers\AdminNominaController;
use App\Http\Controllers\AdminReporteController;
use App\Http\Controllers\CotizacionController;



/*
|--------------------------------------------------------------------------
| Página pública Cartug´s
|--------------------------------------------------------------------------
*/


Route::get('/', function () {

    return view('home.index');

});

/*
|--------------------------------------------------------------------------
| Cotización clientes
|--------------------------------------------------------------------------
*/


Route::get('/cotizacion',
[ CotizacionController::class,'crear'])
->name('cotizacion.crear');



Route::post('/cotizacion',
[ CotizacionController::class,'guardar'])
->name('cotizacion.guardar');



/*
|--------------------------------------------------------------------------
| Panel administrador
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'verified'])->group(function () {


    Route::get('/admin/dashboard',
    [AdminController::class, 'index'])
    ->name('admin.dashboard');



    Route::get('/profile',
    [ProfileController::class, 'edit'])
    ->name('profile.edit');


    Route::patch('/profile',
    [ProfileController::class, 'update'])
    ->name('profile.update');


    Route::delete('/profile',
    [ProfileController::class, 'destroy'])
    ->name('profile.destroy');

    Route::get('/admin/cotizaciones',
    [AdminCotizacionController::class,'index'])
    ->name('admin.cotizaciones');



    Route::get('/admin/cotizaciones/{id}/{estado}',
    [AdminCotizacionController::class,'cambiarEstado'])
    ->name('admin.cotizaciones.estado');



    Route::delete('/admin/cotizaciones/{id}',
    [AdminCotizacionController::class,'eliminar'])
    ->name('admin.cotizaciones.eliminar');

    Route::get('/admin/cotizaciones/{id}',
    [AdminCotizacionController::class,'mostrar'])
    ->name('admin.cotizaciones.detalle');

    Route::get('/admin/empleados',
    [AdminEmpleadoController::class,'index'])
    ->name('admin.empleados');



    Route::get('/admin/empleados/crear',
    [AdminEmpleadoController::class,'crear'])
    ->name('admin.empleados.crear');



    Route::post('/admin/empleados',
    [AdminEmpleadoController::class,'guardar'])
    ->name('admin.empleados.guardar');

    Route::get('/admin/empleados/{id}/editar',
    [AdminEmpleadoController::class,'editar'])
    ->name('admin.empleados.editar');



    Route::put('/admin/empleados/{id}',
    [AdminEmpleadoController::class,'actualizar'])
    ->name('admin.empleados.actualizar');



    Route::delete('/admin/empleados/{id}',
    [AdminEmpleadoController::class,'eliminar'])
    ->name('admin.empleados.eliminar');

    Route::get('/admin/nomina',
    [AdminNominaController::class,'index'])
    ->name('admin.nomina');



    Route::get('/admin/nomina/crear',
    [AdminNominaController::class,'crear'])
    ->name('admin.nomina.crear');

    Route::post('/admin/nomina',
    [AdminNominaController::class,'guardar'])
    ->name('admin.nomina.guardar');

    Route::get('/admin/nomina/{id}/pagar',
    [AdminNominaController::class,'pagar'])
    ->name('admin.nomina.pagar');

    Route::get('/admin/reportes',
    [AdminReporteController::class,'index'])
    ->name('admin.reportes');


});




require __DIR__.'/auth.php';