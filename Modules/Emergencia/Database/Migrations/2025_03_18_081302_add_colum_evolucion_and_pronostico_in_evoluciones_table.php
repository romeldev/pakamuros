<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumEvolucionAndPronosticoInEvolucionesTable extends Migration
{

    public function up()
    {
        Schema::table('evoluciones', function (Blueprint $table) {
            $table->string('EstadoEvolucion',20)->nullable();
            $table->string('Pronostico',20)->nullable();
        });
    }

    public function down()
    {
        Schema::table('evoluciones', function (Blueprint $table) {
            $table->dropColumn('EstadoEvolucion');
            $table->dropColumn('Pronostico');
        });
    }
}
