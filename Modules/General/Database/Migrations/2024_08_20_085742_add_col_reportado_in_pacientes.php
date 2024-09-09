<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColReportadoInPacientes extends Migration
{
    
    public function up()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->boolean('Reportado')->default(false);
            $table->unsignedBigInteger('IdUsuarioReporte')->nullable();
            $table->dateTime('FechaReporte')->nullable();
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('Pacientes', function (Blueprint $table) {
            $table->dropColumn('Reportado');
            $table->dropColumn('IdUsuarioReporte');
            $table->dropColumn('FechaReporte');
        });
    }
}
