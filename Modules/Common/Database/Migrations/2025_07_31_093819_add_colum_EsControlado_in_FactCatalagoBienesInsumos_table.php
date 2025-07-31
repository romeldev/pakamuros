<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumEsControladoInFactCatalagoBienesInsumosTable extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->table('FactCatalogoBienesInsumos', function (Blueprint $table) {
            $table->boolean('EsControlado')->default(false);
        });
    }

    public function down()
    {
        Schema::connection('sigh')->table('FactCatalogoBienesInsumos', function (Blueprint $table) {
            $table->dropColumn('EsControlado');
        });
    }
}
