<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateActividadesView extends Migration
{

    public function up()
    {   
        DB::connection('sigh')->statement("
            IF EXISTS (SELECT * FROM sys.views WHERE object_id = OBJECT_ID(N'VActividades'))
            BEGIN
                DROP VIEW VActividades;
            END
        ");

        DB::connection('sigh')->statement("
            CREATE VIEW VActividades AS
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

    public function down()
    {
        DB::connection('sigh')->statement("
            IF EXISTS (SELECT * FROM sys.views WHERE object_id = OBJECT_ID(N'VActividades'))
            BEGIN
                DROP VIEW VActividades;
            END
        ");
    }
}
