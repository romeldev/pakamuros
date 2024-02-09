<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFarmMovimientoDocumentoViewTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW FarmMovimientoDocumentoView AS
        WITH SplitNames AS (
            SELECT
                MovNumero,
                MovTipo,
                DocumentoNumero,
                ROW_NUMBER() OVER (PARTITION BY MovNumero, MovTipo, DocumentoNumero ORDER BY (SELECT NULL)) AS RowNum,
                split.Name
            FROM
                farmMovimientoDetalle
            CROSS APPLY SISJAEN.dbo.splitstring(DocumentoNumero, '-') AS split
            WHERE
                DocumentoNumero LIKE '%-%'
        )
        SELECT
            MovNumero,
            MovTipo,
            DocumentoNumero,
            MAX(CASE WHEN RowNum = 1 THEN Name END) AS Serie,
            MAX(CASE WHEN RowNum = 2 THEN Name END) AS Correlativo
        FROM
            SplitNames
        GROUP BY
            MovNumero,
            MovTipo,
            DocumentoNumero;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW IF EXISTS FarmMovimientoDocumentoView;");
    }
}
