<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAFamiliarDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('A_familiar_diagnosticos', function (Blueprint $table) {
            $table->id('IdFamiliarDiagnostico');
            $table->foreignId('IdDetalleFamiliar')->nullable();
            $table->foreignId('IdDiagnostico')->nullable();
            $table->datetime('FechaAntecedente')->nullable();
            $table->string('MedicacionActual')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('A_familiar_diagnosticos');
    }
}
