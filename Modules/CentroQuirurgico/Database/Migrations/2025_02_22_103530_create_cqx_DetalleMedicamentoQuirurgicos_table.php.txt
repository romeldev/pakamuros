<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxDetalleMedicamentoQuirurgicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_DetalleMedicamentosQuirurgicos', function (Blueprint $table) {
            $table->id('IdDetalleMedicamentoaQuirurgico');
            $table->foreignId('IdMedicamentoaQuirurgico')->nullable();
            $table->decimal('dosis',11,2)->nullable();
            $table->dateTime('fechaRegistro')->nullable();
            $table->Integer('Estado')->nullable()->default(1);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_DetalleMedicamentosQuirurgicos');
    }
}
