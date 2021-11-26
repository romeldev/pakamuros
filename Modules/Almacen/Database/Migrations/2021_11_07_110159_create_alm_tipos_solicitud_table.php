<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmTiposSolicitudTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_tipos_solicitud', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('color');
            $table->string('icon');
        });
        DB::table('alm_tipos_solicitud')->insert(
            [
                ['nombre' => 'REQUERIMIENTO', 'color'  => 'primary', 'icon' => 'mdi-clipboard-arrow-down-outline'],
                ['nombre' => 'DEVOLUCIÓN', 'color'  => 'warning', 'icon' => 'mdi-clipboard-alert-outline'],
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
        Schema::dropIfExists('alm_tipos_solicitud');
    }
}
