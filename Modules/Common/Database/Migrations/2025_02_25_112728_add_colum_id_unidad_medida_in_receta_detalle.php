<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumIdUnidadMedidaInRecetaDetalle extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('RecetaDetalle', function (Blueprint $table) {
            $table->unsignedInteger('IdUnidadMedidaDosis')->nullable();

            $table->foreign('IdUnidadMedidaDosis')->references('Id')->on('UnidadMedidaDosis');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('RecetaDetalle', function (Blueprint $table) {
            $table->dropForeign(['IdUnidadMedidaDosis']);
            $table->dropColumn('IdUnidadMedidaDosis');
        });
    }
}
