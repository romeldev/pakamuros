<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxMovimientoView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE VIEW v_ox_movimiento
        as
        select *,
        CAST(fecha as datetime) + CAST(hora as datetime) as fecha_hora,
        DATEDIFF(s, '1970-01-01 00:00:00', CAST(fecha as datetime) + CAST(hora as datetime)) AS fecha_hora_unix
        from ox_movimiento;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW v_ox_movimiento;");
    }
}
