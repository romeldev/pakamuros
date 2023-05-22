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
            $table->boolean('is_option')->default(false);
            $table->boolean('is_discharge')->default(false);
            $table->string('color');
            $table->string('icon');
        });
        DB::table('alm_estados_solicitud')->insert(
            [
                ['nombre' => 'PENDIENTE', 'color'  => 'primary', 'icon' => 'mdi-clipboard-edit-outline', 'is_option' => false, 'is_discharge' => false],
                ['nombre' => 'APROBADA', 'color'  => 'warning', 'icon' => 'mdi-clipboard-check-outline', 'is_option' => false, 'is_discharge' => true],
                ['nombre' => 'COMPLETADA', 'color'  => 'success', 'icon' => 'mdi-clipboard-check-multiple-outline', 'is_option' => false, 'is_discharge' => false],
                ['nombre' => 'RECHAZADA', 'color'  => 'error', 'icon' => 'mdi-clipboard-alert-outline', 'is_option' => true, 'is_discharge' => false],
                ['nombre' => 'DEFINITIVA', 'color'  => 'warning', 'icon' => 'mdi-clipboard-check-multiple', 'is_option' => true, 'is_discharge' => true],
                ['nombre' => 'CANCELADA', 'color'  => '', 'icon' => 'mdi-clipboard-outline', 'is_option' => false, 'is_discharge' => false],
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
