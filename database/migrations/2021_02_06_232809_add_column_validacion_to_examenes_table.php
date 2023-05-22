<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumnValidacionToExamenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->bigInteger('IdEmpleadoValido')->nullable();
        });
        DB::connection('sqlsrv_sigh')->table('TiposCargo')->insert(
            ['Cargo' => 'Validar resultados (Laboratorio)']
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->dropColumn('IdEmpleadoValido');
        });
        DB::connection('sqlsrv_sigh')->table('TiposCargo')->where('Cargo', '=', 'Validar resultados (Laboratorio)')->delete();
    }
}
