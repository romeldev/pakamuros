<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPrescripcionGeneralView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sqlsrv')->statement("
        CREATE VIEW v_ox_prescripciones_generales AS
        SELECT presOne.*
        FROM ox_prescripciones AS presOne LEFT JOIN ox_prescripciones AS presTwo
        ON (presOne.id_atencion = presTwo.id_atencion AND
        CONVERT(datetime, CONCAT(presOne.fecha_apertura,' ', CONVERT(varchar, presOne.hora_apertura,108)), 120)
        < CONVERT(datetime, CONCAT(presTwo.fecha_apertura,' ', CONVERT(varchar, presTwo.hora_apertura,108)), 120))
        WHERE presTwo.fecha_apertura is null;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sqlsrv')->statement("DROP VIEW v_ox_prescripciones_generales");
    }
}
