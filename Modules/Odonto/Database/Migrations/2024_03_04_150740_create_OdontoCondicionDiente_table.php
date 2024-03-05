<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOdontoCondicionDienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OdontoCondicionDiente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluacion_id')->nullable()->constrained('OdontoEvaluaciones');
            $table->foreignId('diente_id')->nullable()->constrained('ce_odont_dientes');
            $table->foreignId('seccion_id')->nullable()->constrained('ce_odont_tipos_secciones_dentales');
            $table->foreignId('condicion_id')->nullable()->constrained('ce_odont_condiciones');
            $table->boolean('estado')->nullable()->default(true);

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
        Schema::dropIfExists('OdontoCondicionDiente');
    }
}
