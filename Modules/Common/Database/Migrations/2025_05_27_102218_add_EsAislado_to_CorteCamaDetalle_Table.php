<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEsAisladoToCorteCamaDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CorteCamaDetalle', function (Blueprint $table) {
            $table->boolean('EsAislado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CorteCamaDetalle', function (Blueprint $table) {
            $table->dropColumn('EsAislado');
        });
    }
}
