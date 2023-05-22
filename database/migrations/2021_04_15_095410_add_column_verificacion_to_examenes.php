<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnVerificacionToExamenes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('Examenes', function (Blueprint $table) {
            $table->bigInteger('IdEmpleadoVerifico')->nullable();
            $table->dateTime('FechaVerificacion')->nullable();
        });
        DB::connection('sqlsrv_sigh')->table('TiposCargo')->insert(
            ['Cargo' => 'Verificar resultados (Laboratorio)']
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
            $table->dropColumn('IdEmpleadoVerifico');
            $table->dropColumn('FechaVerificacion');
        });
        DB::connection('sqlsrv_sigh')->table('TiposCargo')->where('Cargo', '=', 'Verificar resultados (Laboratorio)')->delete();
    }
}
