<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefServiciosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        IF OBJECT_ID('RefServiciosV', 'V') IS NULL
            BEGIN
            EXEC('
            CREATE VIEW RefServiciosV AS
                SELECT
                IdProducto,
                Codigo,
                Nombre,
                CodigoCpt
                FROM SIGH..FactCatalogoServicios')            
            END");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            IF OBJECT_ID('RefServiciosV', 'V') IS NOT NULL
            BEGIN
                DROP VIEW RefServiciosV;
            END
        ");
    }
}
