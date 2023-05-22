<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evoluciones', function (Blueprint $table) {
            $table->id('IdEvolucion');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('SecuenciaEstancia')->nullable();
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('IdMedico')->nullable();
            $table->datetime('Fecha');
            // $table->json('Data')->nullable();

            $table->text('Evolucion')->nullable();
            $table->text('Subjetivo')->nullable();
            $table->text('Objetivo')->nullable();
            $table->text('Apreciacion')->nullable();
            $table->text('Plan')->nullable();
            $table->text('EFGeneral')->nullable();
            $table->text('EFRespiratorio')->nullable();
            $table->text('EFCardiovascular')->nullable();
            $table->text('EFAbdomen')->nullable();
            $table->text('EFNeurologico')->nullable();
            $table->text('EFGenitourinario')->nullable();
            $table->text('EFLocomotor')->nullable();
            $table->text('Otros')->nullable();
        });

        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('RecetaCabecera', 'IdEvolucion') ){
                $table->foreignId('IdEvolucion')->nullable();
            }
            // if( !Schema::connection('sigh')->hasColumn('RecetaCabecera', 'IdVisitaMedica') ){
            //     $table->foreignId('IdVisitaMedica')->nullable();
            // }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evoluciones');
    }
}
