<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamenFisicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_examenes_fisicos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('solicitud_id')->unique();
            $table->bigInteger('especialista_id')->nullable();
            $table->string('peso',7)->nullable();
            $table->string('talla',7)->nullable();
            $table->string('presion_diastolica',13)->nullable();
            $table->string('presion_sistolica',13)->nullable();
            $table->integer('frec_cardiaca')->nullable();
            $table->string('temperatura',13)->nullable();
            $table->text('observacion')->nullable();
            $table->foreignId('acces_venoso_id')->constrained('bs_accesos_venosos');

            $table->timestamps();

            $table->foreign('solicitud_id')->references('id')->on('bs_solicitudes') ;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_examenes_fisicos');
    }
}
