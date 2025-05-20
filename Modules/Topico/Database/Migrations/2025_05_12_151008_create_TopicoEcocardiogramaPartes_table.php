<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateTopicoEcocardiogramaPartesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('TopicoEcocardiogramaPartes', function (Blueprint $table) {
            $table->id('IdEcocardiogramaPartes');
            $table->unsignedBigInteger('IdEcocardiograma');

            $table->string('Zona')->nullable();
            $table->string('Comentario')->nullable();
            $table->string('Nombre')->nullable();
            $table->integer('Numero')->nullable();
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TopicoEcocardiogramaPartes');
    }
}
