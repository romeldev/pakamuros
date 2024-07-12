<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvolucionActualView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("CREATE VIEW EvolucionActual AS
            WITH EvolucionActual AS (
                    SELECT Evoluciones1.*
                    FROM  Evoluciones AS Evoluciones1
                    LEFT JOIN Evoluciones AS Evoluciones2
                    ON (Evoluciones1.IdAtencion = Evoluciones2.IdAtencion AND Evoluciones1.Fecha < Evoluciones2.Fecha)
                    WHERE Evoluciones2.Fecha IS NULL
            )
            SELECT * FROM EvolucionActual
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            IF OBJECT_ID('EvolucionActual', 'V') IS NOT NULL
            BEGIN
                DROP VIEW EvolucionActual;
            END
        ");
    }
}
