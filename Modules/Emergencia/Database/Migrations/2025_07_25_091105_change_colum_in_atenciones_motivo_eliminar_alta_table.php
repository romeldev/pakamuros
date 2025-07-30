<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumInAtencionesMotivoEliminarAltaTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('AtencionesMotivoEliminarAlta', function (Blueprint $table) {

            $table->dropPrimary('PK_AtencionesEliminaAlta');
            $table->dateTime('fecha')->change();
        });
    }


    public function down()
    {
        Schema::connection('sigh')->table('AtencionesMotivoEliminarAlta', function (Blueprint $table) {

            $table->date('fecha')->change();
            $table->primary('IdAtencion', 'PK_AtencionesEliminaAlta');

        });
    }
}
