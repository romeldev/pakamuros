<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexRegistrosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_kardex_registros', function (Blueprint $table) {
            $table->id('IdRegistro');
            // $table->foreignId('IdKardex')->constrained('enf_kardex', 'IdKardex');
            $table->foreignId('IdKardex')->nullable();
            $table->text('TipoRecurso')->nullable();
            $table->foreignId('IdRecurso')->nullable();
            $table->foreignId('IdItem')->nullable();
            $table->datetime('Fecha')->nullable();
            $table->string('Hora')->nullable();
            $table->integer('Cantidad')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_kardex_registros');
    }
}
