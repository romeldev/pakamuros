<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_viajes', function (Blueprint $table) {
            $table->id();
            $table->string('lugar',120);
            $table->integer('valorPermanencia');
            $table->foreignId('permanencia_id')->constrained('bs_permanencias');
            $table->date('fechaViaje');
            $table->bigInteger('postulante_id');

            $table->timestamps();

            $table->foreign('postulante_id')->references('id')->on('bs_postulantes') ;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_viajes');
    }
}
