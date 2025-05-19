<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTopicoEcocardiogramaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   
        // Elimina la tabla si existe (sin perder datos si no existen)
        Schema::connection('sigh')->dropIfExists('TopicoEcocardiograma');
        
        Schema::connection('sigh')->create('TopicoEcocardiograma', function (Blueprint $table) {
            $table->id('IdEcocardiograma');
            $table->unsignedBigInteger('IdAtencion');
            $table->unsignedBigInteger('IdUsuarioCrea');
            $table->dateTime('FechaRegistro');

            $table->string('Situs')->nullable();
            $table->string('ConcordanciaAV')->nullable();
            $table->string('ConcordanciaVA')->nullable();
            $table->string('ComunicacionAO')->nullable();
            $table->string('ArteriasCoronarias')->nullable();
            $table->string('Conclusiones')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TopicoEcocardiograma');
    }
}
