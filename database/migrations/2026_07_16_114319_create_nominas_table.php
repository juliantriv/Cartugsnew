<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('nominas', function (Blueprint $table) {

        $table->id();


        $table->foreignId('empleado_id')
              ->constrained('empleados')
              ->cascadeOnDelete();



        $table->string('periodo');
        

        $table->decimal('salario_base',10,2);



        $table->decimal('horas_extra',10,2)
              ->default(0);



        $table->decimal('bonificaciones',10,2)
              ->default(0);



        $table->decimal('descuentos',10,2)
              ->default(0);



        $table->decimal('total_pagar',10,2);



        $table->enum('estado',[
            'Pendiente',
            'Pagada'
        ])->default('Pendiente');



        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nominas');
    }
};
