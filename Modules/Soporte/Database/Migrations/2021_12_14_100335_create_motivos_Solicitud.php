<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMotivosSolicitud extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('so_motivos_solicitud', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
        });
        DB::table('so_motivos_solicitud')->insert(
            [
                ['nombre' => 'DESCARGO DE RECETA']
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
        Schema::dropIfExists('so_motivos_solicitud');
    }
}
