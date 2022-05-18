<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePostulantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_postulantes', function (Blueprint $table) {
            $table->id();
            $table->integer('idPacienteGalanhos')->unique();
            $table->boolean('no_apto_perm')->default(false);
            $table->string('lugarTrabajo', 250)->nullable();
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
        Schema::dropIfExists('bs_postulantes');
    }
}
