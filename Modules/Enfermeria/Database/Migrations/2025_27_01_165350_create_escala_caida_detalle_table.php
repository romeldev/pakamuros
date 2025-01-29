<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEscalaCaidaDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EscalaCaidaDetalle', function (Blueprint $table) {
            $table->unsignedBigInteger('IdEscalaCaida');

            // Para Downton - ADULTOS
            $table->string('nombreDownton')->nullable();
            $table->integer('caidasPreviasDownton')->nullable();
            $table->integer('usoMedicamentosDownton')->nullable();
            $table->integer('deficitSensorialDownton')->nullable();
            $table->integer('estadoMentalDownton')->nullable();
            $table->integer('deambulacionDownton')->nullable();
            $table->integer('puntajeTotalDownton')->nullable();
            $table->string('comentarioDownton')->nullable();

            // Para Norton - ADULTOS
            $table->string('nombreNorton')->nullable();
            $table->integer('condicionFisicaNorton')->nullable();
            $table->integer('estadoMentalNorton')->nullable();
            $table->integer('actividadNorton')->nullable();
            $table->integer('movilidadNorton')->nullable();
            $table->integer('incontinenciaNorton')->nullable();
            $table->integer('puntajeTotalNorton')->nullable();
            $table->string('comentarioNorton')->nullable();

            // Para Humpy Dumpty - Pediatricos
            $table->string('nombreHumpty')->nullable();
            $table->integer('diagnosticoHumpty')->nullable();
            $table->integer('deterioroCognitivoHumpty')->nullable();
            $table->integer('factoresAmbientalesHumpty')->nullable();
            $table->integer('cirugiaSedacionHumpty')->nullable();
            $table->integer('medicacionHumpty')->nullable();
            $table->integer('puntajeTotalHumpty')->nullable();
            $table->string('comentarioHumpty')->nullable();

            // Para Humpy Braden Q - Pediatricos
            $table->string('nombreBraden')->nullable();
            $table->integer('movilidadBraden')->nullable();
            $table->integer('actividadBraden')->nullable();
            $table->integer('percepcionSensorialBraden')->nullable();
            $table->integer('humedadBraden')->nullable();
            $table->integer('friccionCizaBraden')->nullable();
            $table->integer('nutricionBraden')->nullable();
            $table->integer('perfusionBraden')->nullable();
            $table->integer('puntajeTotalBraden')->nullable();
            $table->string('comentarioBraden')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EscalaCaidaDetalle');
    }
}
