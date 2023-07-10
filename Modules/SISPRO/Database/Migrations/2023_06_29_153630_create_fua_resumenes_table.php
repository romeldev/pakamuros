<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuaResumenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fua_resumenes', function (Blueprint $table) {
            $table->id('IdResumen');
            $table->string('Anio');
            $table->string('Mes');
            $table->string('NroEnvio');
            $table->string('NombrePaquete');
            $table->string('VersionTrama');
            $table->integer('CantATE');
            $table->integer('CantSMI');
            $table->integer('CantDIA');
            $table->integer('CantMED');
            $table->integer('CantINS');
            $table->integer('CantPRO');
            $table->integer('CantSER');
            $table->integer('CantNRN');
            $table->string('NombreApp')->nullable();
            $table->string('VersionApp')->nullable();
            $table->string('VersionEnvio')->nullable();
            $table->integer('IdTipoDocEmisor')->nullable();
            $table->string('NroDocEmisor')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fua_resumenes');
    }
}
