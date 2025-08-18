<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVwCatalogoServiciosVView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         DB::statement("
        IF NOT EXISTS (
            SELECT * FROM sys.views WHERE object_id = OBJECT_ID(N'[dbo].[CatalogoServiciosV]')
        )
        EXEC('
            CREATE VIEW [dbo].[CatalogoServiciosV] AS
            SELECT
                IdProducto,
                Codigo,
                Nombre,
                CodigoCpt
                FROM SIGH..FactCatalogoServicios
        ')
    ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS CatalogoServiciosV');
    }
}
