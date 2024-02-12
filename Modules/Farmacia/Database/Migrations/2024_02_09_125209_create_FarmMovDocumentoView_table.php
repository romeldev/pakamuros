<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFarmMovDocumentoViewTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW FarmMovDocumentoView AS
        WITH MovFiltered AS (
            SELECT  MovNumero, MovTipo, DocumentoNumero
            FROM farmMovimientoDetalle
            WHERE LEN(DocumentoNumero) > 1
            GROUP BY MovNumero, MovTipo, DocumentoNumero
        ), SplitNames AS (
            SELECT MovNumero, MovTipo, DocumentoNumero, split.Value, split.RowNumber
            FROM MovFiltered
            CROSS APPLY dbo.SplitStringWithRow(DocumentoNumero, '-') as split
        ), MovBuilded AS (
				SELECT MovNumero, MovTipo, DocumentoNumero,
                MAX(CASE WHEN RowNumber = 1 THEN Value END) COLLATE Modern_Spanish_CI_AS AS Serie ,
                CAST(MAX(CASE WHEN RowNumber = 2 THEN Value END) AS INT) AS CorrelativoInt,
				MAX(CASE WHEN RowNumber = 2 THEN Value END) COLLATE Modern_Spanish_CI_AS AS Correlativo
                FROM SplitNames
                GROUP BY
                    MovNumero,
                    MovTipo,
                    DocumentoNumero
		)
        SELECT MovNumero, MovTipo, DocumentoNumero, Serie, Correlativo, CorrelativoInt, comprobante.IdComprobantePago
        FROM MovBuilded
	    LEFT JOIN CajaComprobantesPago AS comprobante ON Serie = comprobante.NroSerie AND Correlativo = CAST(comprobante.NroDocumento AS INT)
        WHERE Serie IS NOT NULL AND Correlativo IS NOT NULL;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW FarmMovDocumentoView;");
    }
}
