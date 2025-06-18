<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateVActividades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("
            ALTER VIEW VActividades AS
            SELECT
                'FactCatalogoServicios' AS Tabla,
                cat.IdProducto as Id,
                cat.Codigo COLLATE Modern_Spanish_CI_AS AS Codigo,
                cat.CodigoHis AS CodigoHis,
                cat.Nombre COLLATE Modern_Spanish_CI_AS AS Descripcion,
                cat.idEstado as Estado
            FROM dbo.FactCatalogoServicios as cat
            UNION All
            SELECT
                'Diagnosticos' AS Tabla,
                dx.IdDiagnostico as Id,
                dx.CodigoCIE10 COLLATE Modern_Spanish_CI_AS AS Codigo,
                dx.CodigoHis AS CodigoHis,
                dx.Descripcion COLLATE Modern_Spanish_CI_AS AS Descripcion,
                dx.EsActivo as Estado
            FROM dbo.Diagnosticos as dx
            
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("
            ALTER VIEW VActividades AS
            SELECT
                'FactCatalogoServicios' AS Tabla,
                cat.IdProducto as Id,
                cat.IdTipoActividad, 
                cat.Codigo COLLATE Modern_Spanish_CI_AS AS Codigo,
                cat.Nombre COLLATE Modern_Spanish_CI_AS AS Descripcion,
                cat.idEstado as Estado
            FROM dbo.FactCatalogoServicios as cat
            UNION All
            SELECT
                'Diagnosticos' AS Tabla,
                dx.IdDiagnostico as Id,
                dx.IdTipoActividad, 
                dx.codigoCIEsinPto COLLATE Modern_Spanish_CI_AS AS Codigo,
                dx.Descripcion COLLATE Modern_Spanish_CI_AS AS Descripcion,
                dx.EsActivo as Estado
            FROM dbo.Diagnosticos as dx
            
        ");
    }
}
