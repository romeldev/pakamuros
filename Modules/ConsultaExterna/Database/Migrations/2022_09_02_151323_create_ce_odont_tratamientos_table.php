<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontTratamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_tratamientos', function (Blueprint $table) {
            $table->id();
            $table->string('edad',7);
            $table->unsignedTinyInteger('tipo_edad_id');
            $table->string('peso',7);
            $table->string('talla',7);
            $table->string('temperatura',13);
            $table->string('presion_arterial',13);
            $table->foreignId('evaluacion_id')->nullable()->constrained('ce_odont_evaluaciones');
            $table->foreignId('plan_tratamiento_id')->nullable()->constrained('ce_odonto_tipos_tratamientos');
            $table->string('motivo_atencion', 100)->nullable();
            $table->unsignedBigInteger('diagnotico_id')->nullable();
            $table->unsignedBigInteger('especialista_id')->nullable();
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
        Schema::dropIfExists('ce_odont_tratamientos');
    }
}
