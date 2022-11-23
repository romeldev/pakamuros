<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVisitasMedicasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visitas_medicas', function (Blueprint $table) {
            $table->id('IdVisitaMedica');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('IdMedico')->nullable();
            $table->datetime('Fecha');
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
            $table->text('EFGenitouterino')->nullable();
            $table->text('EFLocomotor')->nullable();
            $table->text('Otros')->nullable();
        });

        //agregar columas en db galenhos
        Schema::connection('sigh')->table('AtencionesDiagnosticos', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('AtencionesDiagnosticos', 'IdVisitaMedica') ){
                $table->foreignId('IdVisitaMedica')->nullable();
            }
        });
        Schema::connection('sigh')->table('RecetaCabecera', function (Blueprint $table) {
            if( !Schema::connection('sigh')->hasColumn('RecetaCabecera', 'IdVisitaMedica') ){
                $table->foreignId('IdVisitaMedica')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('visitas_medicas');
    }
}
