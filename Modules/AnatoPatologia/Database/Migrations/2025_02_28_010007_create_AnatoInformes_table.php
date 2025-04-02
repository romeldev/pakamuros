<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoInformesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoInformes', function (Blueprint $table) {
            $table->id('IdInforme');
            $table->unsignedBigInteger('IdSolicitud')->nullable();
            $table->string('EstadoPro');
            $table->integer('IdUsuario')->nullable();
            $table->dateTime('FechaRecepcion')->nullable();
            $table->integer('UsuarioFinaliza')->nullable();
            $table->timestamps();
            $table->foreign('IdSolicitud')->references('IdSolicitud')->on('AnatoSolicitudes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoInformes');
    }
}
