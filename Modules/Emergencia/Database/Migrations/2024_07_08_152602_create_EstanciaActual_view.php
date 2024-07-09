<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEstanciaActualView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW EstanciaActual AS
            WITH EstanciaActual AS (
                SELECT Estancias1.*
                FROM  AtencionesEstanciaHospitalaria AS Estancias1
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
        if (DB::connection('sigh')->select("SELECT OBJECT_ID('EstanciaActual', 'V') AS ViewExists")[0]->ViewExists) {
            DB::connection('sigh')->statement('DROP VIEW EstanciaActual');
        }
    }
}
