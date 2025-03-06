<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefMedicamentosView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement(
            " IF OBJECT_ID('RefMedicamentosV', 'V') IS NULL
            BEGIN
            EXEC('CREATE VIEW RefMedicamentosV AS
                    SELECT
                    IdProducto,
                    LTRIM(RTRIM(Codigo)) as Codigo,
                    LTRIM(RTRIM(Nombre)) as Nombre,
                    LTRIM(RTRIM(Denominacion)) as Denominacion,
                    LTRIM(RTRIM(Concentracion)) as Concentracion,
                    LTRIM(RTRIM(Presentacion)) as Presentacion,
                    LTRIM(RTRIM(FormaFarmaceutica)) as FormaFarmaceutica,
                    TipoProducto
                    FROM SIGH..FactCatalogoBienesInsumos')
            END
            "
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("
            IF OBJECT_ID('RefMedicamentosV', 'V') IS NOT NULL
            BEGIN
                DROP VIEW RefMedicamentosV;
            END
        ");
    }
}
