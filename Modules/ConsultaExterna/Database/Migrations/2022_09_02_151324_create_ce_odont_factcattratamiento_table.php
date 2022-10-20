<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontFactcattratamientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odont_factcattratamientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluacion_id')->nullable()->constrained('ce_odont_evaluaciones');
            $table->foreignId('tratamiento_id')->nullable()->constrained('ce_odont_tratamientos');
            $table->foreignId('diagnostico_id');
            $table->foreignId('factcattratamiento_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ce_odont_factcattratamientos');
    }
}
