<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDiabetesDatosAdicionalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DiabetesDatosAdicionales', function (Blueprint $table) {
            $table->id('IdAdicional');
            $table->foreignId('IdSeguimiento')->constrained('DiabetesSeguimientos', 'IdSeguimiento');
            $table->unsignedBigInteger('IdMedicoTratante');
            $table->text('CmpMedicoTratante');
            $table->unsignedBigInteger('IdProfesionalCompleto');
            $table->unsignedBigInteger('IdColegioProfCompleto');
            $table->text('ColegiaturaProf');
            $table->boolean('PuedeEnviar')->default(true);
            $table->longText('Observaciones')->nullable();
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
        Schema::dropIfExists('DiabetesDatosAdicionales');
    }
}
