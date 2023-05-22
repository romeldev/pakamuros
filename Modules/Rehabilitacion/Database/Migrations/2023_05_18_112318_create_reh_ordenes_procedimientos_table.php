<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRehOrdenesProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reh_ordenes_procedimientos', function (Blueprint $table) {
            $table->foreignId('IdOrdenTerapia')->constrained('reh_ordenes_terapias', 'IdOrdenTerapia');
            $table->foreignId('IdProcedimiento')->constrained('reh_procedimientos', 'IdProcedimiento');
            $table->text('Indicaciones')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reh_ordenes_procedimientos');
    }
}
