<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    /**
     * Cambiar nombre de tabla.
     */
    public function up(): void
    {
        Schema::rename(
            'cotizacions',
            'cotizaciones'
        );
    }


    /**
     * Revertir cambio.
     */
    public function down(): void
    {
        Schema::rename(
            'cotizaciones',
            'cotizacions'
        );
    }

};