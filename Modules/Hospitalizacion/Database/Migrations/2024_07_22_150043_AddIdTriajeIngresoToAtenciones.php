<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdTriajeIngresoToAtenciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->integer('IdTriajeIngreso')->nullable();
        });


        DB::connection('sigh')->statement('UPDATE Atenciones
            SET Atenciones.IdTriajeIngreso = Triajes.IdTriaje
            FROM Atenciones
            LEFT JOIN SISJAEN..em_triajes AS Triajes ON Triajes.IdAtencion = Atenciones.IdAtencion
            WHERE Atenciones.IdTipoServicio = 2
            AND Triajes.IdTriaje IS NOT NULL
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('Atenciones', function (Blueprint $table) {
            $table->dropColumn('IdTriajeIngreso')->nullable();
        });
    }
}
