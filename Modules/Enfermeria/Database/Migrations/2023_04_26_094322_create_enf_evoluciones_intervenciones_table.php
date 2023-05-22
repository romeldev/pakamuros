<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfEvolucionesIntervencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_evoluciones_intervenciones', function (Blueprint $table) {
            $table->id('IdEvolucionIntervencion');
            $table->foreignId('IdEvolucion')->constrained('enf_evoluciones', 'IdEvolucion');
            $table->foreignId('IdIntervencion')->constrained('enf_nic_intervenciones', 'IdIntervencion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_evoluciones_intervenciones');
    }
}
