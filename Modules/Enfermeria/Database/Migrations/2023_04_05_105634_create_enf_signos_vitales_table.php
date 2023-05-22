<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfSignosVitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_signos_vitales', function (Blueprint $table) {
            $table->id('IdSignoVital');
            $table->foreignId('IdAtencion');
            $table->string('Presion')->nullable();
            $table->string('Temp')->nullable();
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Pulso')->nullable();
            $table->string('Sato2')->nullable();
            $table->string('Fc')->nullable();
            $table->string('Fr')->nullable();
            $table->foreignId('IdUsuario');
            $table->datetime('Fecha');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_signos_vitales');
    }
}
