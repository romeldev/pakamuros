<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRespuestaChecklistTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_respuesta_checklist', function (Blueprint $table) {
            $table->id('IdRespuesta');
            $table->text('Respuesta')->nullable();
            $table->foreignId('IdSolicitud')->nullable();         
            $table->timestamps();
        });
    }
 
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_respuesta_checklist');
    }
}
