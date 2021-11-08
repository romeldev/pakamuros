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
        });
        DB::table('alm_estados_solicitud')->insert(
            [
                ['nombre' => 'REGISTRADA'],
                ['nombre' => 'APROBADA'],
                ['nombre' => 'COMPLETADA'],
                ['nombre' => 'RECHAZADA'],
                ['nombre' => 'CANCELADA'],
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
