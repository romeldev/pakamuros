<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterLabCabeceraTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('InterLabCabecera', function (Blueprint $table) {
            $table->bigIncrements('identificador');
            $table->string('num_orden', 40);
            $table->string('Historia', 10)->nullable();
            $table->string('PacienteEmail', 100)->nullable();
            $table->string('PacienteFiliacion', 100);
            $table->integer('PacienteId')->nullable();
            $table->integer('PacienteTipoDocumento')->nullable();
            $table->string('PacienteDocumento', 20)->nullable();
            $table->string('aPaterno', 200);
            $table->string('aMaterno', 200);
            $table->string('primerNombre', 200);
            $table->string('segundoNombre', 200);
            $table->string('sexo', 1)->nullable();
            $table->date('fnacimiento')->nullable();
            $table->string('cama', 20)->nullable();
            $table->string('dxCodigo', 20)->nullable();
            $table->string('dx', 300)->nullable();
            $table->string('medicoDNI', 8)->nullable();
            $table->string('medico', 150)->nullable();
            $table->string('medicoColegiatura', 10)->nullable();
            $table->string('servicioCodigo', 150)->nullable();
            $table->string('servicio', 250)->nullable();
            $table->dateTime('fechaHoraMuestra')->useCurrent();
            $table->integer('isEstado')->nullable();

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
        Schema::dropIfExists('InterLabCabecera');
    }
}
