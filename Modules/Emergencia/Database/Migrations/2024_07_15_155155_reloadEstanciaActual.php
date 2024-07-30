<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ReloadEstanciaActual extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("ALTER VIEW EstanciaActual AS
            WITH EstanciaActual AS (
                SELECT Estancias1.*
                FROM AtencionesEstanciaHospitalaria AS Estancias1
                LEFT JOIN AtencionesEstanciaHospitalaria AS Estancias2
                ON (Estancias1.IdAtencion = Estancias2.IdAtencion AND Estancias1.Secuencia < Estancias2.Secuencia)
                WHERE Estancias2.Secuencia IS NULL
            )
            SELECT * FROM EstanciaActual
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // DB::connection('sigh')->statement("
        //     IF OBJECT_ID('EstanciaActual', 'V') IS NOT NULL
        //     BEGIN
        //         DROP VIEW EstanciaActual;
        //     END
        // ");
    }
}
