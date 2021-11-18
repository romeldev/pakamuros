<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmEstadosSolicitudTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_estados_solicitud', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('color');
            $table->string('icon');
        });
        DB::table('alm_estados_solicitud')->insert(
            [
                ['nombre' => 'PENDIENTE', 'color'  => 'primary', 'icon' => 'mdi-pencil-circle-outline'],
                ['nombre' => 'APROBADA', 'color'  => 'warning', 'icon' => 'mdi-forklift'],
                ['nombre' => 'ENTREGADA', 'color'  => 'warning', 'icon' => 'mdi-forklift'],
                ['nombre' => 'COMPLETADA', 'color'  => 'success', 'icon' => 'mdi-check-circle-outline'],
                ['nombre' => 'RECHAZADA', 'color'  => 'error', 'icon' => 'mdi-alert-decagram-outline'],
                ['nombre' => 'CANCELADA', 'color'  => '', 'icon' => 'mdi-close-circle-outline'],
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
        Schema::dropIfExists('alm_estados_solicitud');
    }
}
