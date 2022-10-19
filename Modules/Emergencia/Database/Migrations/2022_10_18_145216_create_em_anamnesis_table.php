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
            $table->integer('tipo')->nullable();
            $table->text('motivo_consulta')->nullable();
            $table->text('tiempo_enfermedad')->nullable();
            $table->text('relato')->nullable();
            $table->text('antecedentes')->nullable();
            $table->text('ef_general')->nullable();
            $table->text('ef_respiratorio')->nullable();
            $table->text('ef_cardiovascular')->nullable();
            $table->text('ef_abdomen')->nullable();
            $table->text('ef_neurologico')->nullable();
            $table->text('ef_genitorurinario')->nullable();
            $table->text('ef_locomotor')->nullable();
            $table->text('ef_otros')->nullable();
            $table->text('evolucion')->nullable();

            $table->foreignId('tipo_servicio_id')->nullable();
            $table->foreignId('servicio_id')->nullable();
            $table->foreignId('empleado_id')->nullable();
            $table->foreignId('paciente_id')->nullable();
            $table->foreignId('atencion_id')->nullable();
            $table->foreignId('visita_id')->nullable();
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
