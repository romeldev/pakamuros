<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCatalogoServiciosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        IF OBJECT_ID('CatalogoServiciosV', 'V') IS NULL
            BEGIN
            EXEC('
            CREATE VIEW CatalogoServiciosV AS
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
            IF OBJECT_ID('CatalogoServiciosV', 'V') IS NOT NULL
            BEGIN
                DROP VIEW CatalogoServiciosV;
            END
        ");
    }
}
