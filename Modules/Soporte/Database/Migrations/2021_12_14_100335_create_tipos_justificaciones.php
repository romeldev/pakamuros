<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTiposJustificaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('so_tipos_justificaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedBigInteger('motivo_id')->nullable();

            $table->foreign('motivo_id')->references('id')->on('so_motivos_solicitud');
        });
        DB::table('so_tipos_justificaciones')->insert(
            [
                ['nombre'  => 'RECETA', 'motivo_id'  => 1]
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('so_tipos_justificaciones');
    }
}
