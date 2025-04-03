<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoSubprocesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoSubprocesos', function (Blueprint $table) {
            $table->id('IdSubproceso');
            $table->unsignedBigInteger('IdInforme')->nullable();
            $table->boolean('Tejido')->nullable();
            $table->integer('UsuarioTejido')->nullable();
            $table->dateTime('FechaTejido')->nullable();
            $table->boolean('Inclusion')->nullable();
            $table->integer('UsuarioInclusion')->nullable();
            $table->dateTime('FechaInclusion')->nullable();
            $table->boolean('Corte')->nullable();
            $table->integer('UsuarioCorte')->nullable();
            $table->dateTime('FechaCorte')->nullable();
            $table->boolean('Coloracion')->nullable();
            $table->integer('UsuarioColoracion')->nullable();
            $table->dateTime('FechaColoracion')->nullable();
            $table->boolean('Lamina')->nullable();
            $table->integer('UsuarioLamina')->nullable();
            $table->dateTime('FechaLamina')->nullable();
            $table->boolean('Prelectura')->nullable();
            $table->integer('UsuarioPrelectura')->nullable();
            $table->dateTime('FechaPrelectura')->nullable();
            $table->timestamps();
            $table->foreign('IdInforme')->references('IdInforme')->on('AnatoInformes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoSubprocesos');
    }
}
