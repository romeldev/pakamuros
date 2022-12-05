<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmTriajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_triajes', function (Blueprint $table) {
            $table->id('IdTriaje');

            // DATOS ATENCION
            $table->foreignId('IdServicioTriaje')->nullable();
            $table->integer('Tipo')->nullable(); // preadmin, atencion, visita
            $table->integer('TipoAtencion')->nullable();
            $table->foreignId('IdTipoServicio')->nullable();
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('IdCama')->nullable();
            $table->foreignId('IdOrigenAtencion')->nullable();
            $table->foreignId('IdTipoGravedad')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdMotivoAtencion')->nullable();
            $table->foreignId('IdAtencion')->nullable();

            // PACIENTE
            $table->boolean('SinHistoria')->nullable();
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdTipoEdad')->nullable();
            $table->integer('Edad')->nullable();
            $table->foreignId('IdTipoSexo')->nullable();
            $table->foreignId('IdDocIdentidad')->nullable();
            $table->foreignId('NroDocumento')->nullable();
            $table->string('ApellidoPaterno')->nullable();
            $table->string('ApellidoMaterno')->nullable();
            $table->string('Nombres')->nullable();

            // SIGNOS VITALES
            $table->string('Presion')->nullable();
            $table->string('Temp')->nullable();
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Pulso')->nullable();
            $table->string('Sato2')->nullable();
            $table->string('Fc')->nullable();
            $table->string('Fr')->nullable();

            // ANAMNESIS
            $table->text('MotivoConsulta')->nullable();
            $table->text('TiempoEnfermedad')->nullable();
            $table->text('Relato')->nullable();
            $table->text('Antecedentes')->nullable();
            $table->text('EFGeneral')->nullable();
            $table->text('EFRespiratorio')->nullable();
            $table->text('EFCardiovascular')->nullable();
            $table->text('EFAbdomen')->nullable();
            $table->text('EFNeurologico')->nullable();
            $table->text('EFGenitorurinario')->nullable();
            $table->text('EFLocomotor')->nullable();
            $table->text('EFOtros')->nullable();
            $table->text('Evolucion')->nullable();

            $table->string('IdSiaSis')->nullable();
            $table->string('CodigoEstablAdscripcion')->nullable();
            $table->text('Foto')->nullable();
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
        Schema::dropIfExists('em_triajes');
    }
}
