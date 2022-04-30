<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViajeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_viaje', function (Blueprint $table) {
            $table->id();
            $table->string('lugar',120);
            $table->integer('valorPermanencia');
            $table->foreignId('permanencia_id')->constrained('permanencias');
            $table->datetime('fechaViaje');
            $table->bigInteger('id_postulante');

            $table->timestamps();

            $table->foreign('id_postulante')->references('id')->on('bs_postulante') ;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_viaje');
    }
}
