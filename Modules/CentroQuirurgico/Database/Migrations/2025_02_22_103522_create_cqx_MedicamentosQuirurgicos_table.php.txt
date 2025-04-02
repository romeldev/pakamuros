<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxMedicamentosQuirurgicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_MedicamentosQuirurgicos', function (Blueprint $table) {
            $table->id('IdMedicamentoaQuirurgico');
            $table->foreignId('IdAtencion');
            $table->foreignId('IdMedicamento');
            $table->foreignId('IdVia')->nullable();
            $table->Integer('EstadoRegistro')->nullable()->default(1);
            $table->Integer('EstadoBandera')->nullable()->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_MedicamentosQuirurgicos');
    }
}
