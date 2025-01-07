<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuditoriaRENIEC extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('AuditoriaReniec')){
            Schema::create('AuditoriaReniec', function (Blueprint $table) {
                $table->id('IdAuditoria');
                $table->string('IdApp');
                $table->string('Usuario');
                $table->string('IpUsuario');
                $table->string('UrlAplicativo');
                $table->string('ModuloAplicativo');
                $table->string('TipoDocumentoConsulta');
                $table->string('NumeroDocumentoConsulta');
                $table->dateTime('FechaHoraConsulta');
                $table->string('RespuestaConsulta');
                $table->string('Observaciones')->nullable();
                $table->text('Payload')->nullable();
                $table->timestamps();
            });
        }
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('AuditoriaReniec');
    }
}
