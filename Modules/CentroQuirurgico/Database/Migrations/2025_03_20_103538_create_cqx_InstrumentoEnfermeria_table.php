<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxInstrumentoEnfermeriaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_InstrumentoEnfermeria', function (Blueprint $table) {
            $table->id('IdInstrumentoEnfermeria');
            $table->foreignId('IdAtencion')->nullable();
            $table->dateTime('FechaRegistro')->nullable();
            

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIFfExists('cqx_InstrumentoEnfermeria');
    }
}
