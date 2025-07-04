<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateHgjIciDiarioLoteSp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE PROCEDURE hgj_ici_diario_lote_sp(@fecha varchar(10), @regenerar varchar(2)) as
        BEGIN
            declare @idAlmacen int = null;
            declare FarmaciasCursor CURSOR FOR (select valorInt from h_farmacia_config where clave in ('FARMACIA_ICI', 'ALMACEN_IDI','FARMACIA_ICI_DONACION') and tipo = 'int');
            open FarmaciasCursor;
            FETCH NEXT FROM FarmaciasCursor INTO @idAlmacen;
            WHILE @@FETCH_STATUS = 0
            BEGIN
                exec hgj_ici_diario_lote_farm_sp @idAlmacen, @fecha, @regenerar;
                FETCH NEXT FROM FarmaciasCursor INTO @idAlmacen;
            END;
            CLOSE FarmaciasCursor;
            DEALLOCATE FarmaciasCursor;
        END;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE hgj_ici_diario_lote_sp");
    }
}
