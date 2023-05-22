<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExamenesPreDonacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_examenes_pre_donacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('bs_solicitudes');
            $table->unsignedInteger('tomo_prueba_id')->nullable();
            $table->unsignedInteger('valido_prueba_id')->nullable();
            $table->foreignId('gruposanguineo_id')->constrained('bs_grupos_sanguineos');
            $table->float('titulacion');
            $table->float('score');
            $table->float('hemoglobina');
            $table->float('hematocrito');
            $table->foreignId('fenotipo_id')->constrained('bs_fenotipos_rh');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_examenes_pre_donacion');
    }
}
