<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProcedureHGJSPLABORATORIOPRODRANGFECHAHORA extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE PROCEDURE HGJ_SP_LABORATORIO_PROD_RANG_FECHA_HORA(@init varchar(max), @end varchar(max)) AS
BEGIN
DECLARE @select_query AS NVARCHAR(MAX) ='';
SET @select_query = 'SELECT * FROM(SELECT exa.clave_e, exa.Descripcion,ol.Estado FROM Examenes as exa
INNER JOIN OrdenesLaboratorio AS ol ON exa.IdOrdenLaboratorio = ol.IdOrdenLaboratorio
WHERE examen_id IS NULL
AND exa.FechaCreacion BETWEEN {ts'''+@init+'''} AND {ts'''+@end+'''})
AS Data PIVOT(COUNT(Estado) FOR Estado IN([Completado],[Procesando],[Ingresado])) AS pvt';
execute(@select_query)
END
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE HGJ_SP_LABORATORIO_PROD_RANG_FECHA_HORA");
    }
}
