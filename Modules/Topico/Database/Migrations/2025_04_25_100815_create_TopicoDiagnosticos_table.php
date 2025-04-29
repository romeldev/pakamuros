<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTopicoDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('TopicoDiagnosticos', function (Blueprint $table) {
            $table->id('IdTopicoDiagnostico');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdClasificacionDx');
            $table->unsignedBigInteger('IdDiagnostico');
            $table->unsignedBigInteger('IdSubclasificacionDx');

            $table->unsignedBigInteger('IdDiagnosticoOrden');
            $table->unsignedBigInteger('IdSubclasificacionDxOrden');

            $table->integer('labConfHIS')->nullable();
            $table->integer('GrupoHIS')->nullable();
            $table->integer('SubGrupoHIS')->nullable();
            $table->unsignedBigInteger('idordenDx')->nullable();

            $table->unsignedBigInteger('IdHisLab')->nullable();
            $table->unsignedBigInteger('IdHisLab2')->nullable();
            $table->unsignedBigInteger('IdHisLab3')->nullable();
            $table->string('ValorNumericoLabs',11)->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TopicoDiagnosticos');
    }
}
