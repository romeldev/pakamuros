<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmAnamnesisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_anamnesis', function (Blueprint $table) {
            $table->id();
            $table->integer('Tipo')->nullable();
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

            $table->foreignId('IdTipoServicio')->nullable();
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdVisita')->nullable();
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
        Schema::dropIfExists('em_anamnesis');
    }
}
