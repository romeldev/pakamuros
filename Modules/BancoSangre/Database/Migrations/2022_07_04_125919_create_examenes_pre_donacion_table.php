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
            $table->foreignId('solicitud_id')->unique()->constrained('bs_solicitudes');
            $table->unsignedInteger('tomo_prueba_id')->nullable();
            $table->unsignedInteger('valido_prueba_id')->nullable();
            $table->string('grupo_sanguineo',3)->nullable();
            $table->string('factor_rh')->nullable();
            $table->float('titulacion')->nullable();
            $table->float('score')->nullable();
            $table->float('hemoglobina')->nullable();
            $table->float('hematocrito')->nullable();
            $table->foreignId('fenotipo_id')->nullable()->constrained('bs_fenotipos_rh');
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
