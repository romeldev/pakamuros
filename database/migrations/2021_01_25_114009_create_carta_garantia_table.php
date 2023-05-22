<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartaGarantiaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_carta_garantia', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->float('monto');
            $table->string('tipo_acomp');
            $table->string('nom_acomp')->nullable();
            $table->string('num_acomp')->nullable();
            $table->string('manometro')->nullable();
            $table->string('frasco_humidificador')->nullable();
            $table->string('flujometro')->nullable();
            $table->string('carro_portable')->nullable();
            $table->date('fecha');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_carta_garantia');
    }
}
