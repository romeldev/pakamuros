<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoInformesMicroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoInformesMicro', function (Blueprint $table) {
            $table->id('IdInformeMicro');
            $table->string('Descripcion', 500);
            $table->unsignedBigInteger('IdInforme')->nullable();
            $table->integer('IdUsuario')->nullable();
            $table->dateTime('FechaRegistro')->nullable();
            $table->timestamps();
            $table->foreign('IdInforme')->references('IdInforme')->on('AnatoInformes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoInformesMicro');
    }
}
