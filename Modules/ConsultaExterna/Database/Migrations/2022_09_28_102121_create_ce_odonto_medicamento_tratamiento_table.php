<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCeOdontoMedicamentoTratamientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ce_odonto_medicamento_tratamiento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tratamiento_id')->nullable()->constrained('ce_odont_tratamientos');
            $table->foreignId('medicamento_id');
            $table->float('dosis')->nullable();
            $table->string('frecuencia', 100)->nullable();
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
        Schema::dropIfExists('ce_odonto_medicamento_tratamiento');
    }
}
