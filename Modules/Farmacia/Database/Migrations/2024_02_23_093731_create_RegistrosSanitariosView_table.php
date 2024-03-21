<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateRegistrosSanitariosViewTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement("CREATE VIEW RegistrosSanitariosView AS
        SELECT IdProducto, Lote, RegistroSanitario, FechaVencimiento, IdTipoSalidaBienInsumo
        FROM farmMovimientoDetalle as md
        INNER JOIN farmMovimiento AS m ON md.MovTipo = m.MovTipo AND md.MovNumero = m.MovNumero
        WHERE m.idEstadoMovimiento = 1
        AND md.MovTipo = 'E'
        AND RegistroSanitario IS NOT NULL
        AND RegistroSanitario != 'NULL'
        GROUP BY IdProducto, RegistroSanitario, Lote, FechaVencimiento, IdTipoSalidaBienInsumo;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP VIEW RegistrosSanitariosView");
    }
}
