<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddIdUsuarioToOrdenesLaboratorioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
            $table->unsignedBigInteger('IdUsuarioReg')->nullable();
        });

        DB::statement("UPDATE OrdenesLaboratorio
                        SET OrdenesLaboratorio.IdUsuarioReg = aud.IdEmpleado
                        FROM OrdenesLaboratorio
                        INNER JOIN Auditorias AS aud
                            ON aud.IdReferencial = OrdenesLaboratorio.IdOrdenLaboratorio
                            AND aud.Tabla = 'OrdenesLaboratorio'
                            AND aud.Accion = 'Registrar';");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('OrdenesLaboratorio', function (Blueprint $table) {
            $table->dropColumn('IdUsuarioReg');
        });
    }
}
