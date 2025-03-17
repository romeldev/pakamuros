<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoSolicitudesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoSolicitudes', function (Blueprint $table) {
            $table->id('IdSolicitud');
            $table->string('CodigoMuestra');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdTipoSolicitud')->nullable();
            $table->integer('IdProcedimiento')->nullable();
            $table->integer('IdUsuario');
            $table->string('Estado')->nullable();
            $table->dateTime('FechaRegistro')->nullable();

            $table->foreign('IdTipoSolicitud')->references('IdTipoSolicitud')->on('AnatoTipoSolicitud')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoSolicitudes');
    }
}
