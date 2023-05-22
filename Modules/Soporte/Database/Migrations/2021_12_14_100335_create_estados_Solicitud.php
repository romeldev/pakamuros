<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstadosSolicitud extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('so_estados_solicitud', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('color');
            $table->string('icon');
        });
        DB::table('so_estados_solicitud')->insert(
            [
                ['nombre' => 'Activo', 'color' => 'success', 'icon' => ''],
                ['nombre' => 'Finalizado', 'color' => 'error', 'icon' => ''],
                ['nombre' => 'Oculto', 'color'  => '', 'icon' => ''],
                ['nombre' => 'Anulado', 'color' => 'warning', 'icon' => ''],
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
        Schema::dropIfExists('so_estados_solicitud');
    }
}
