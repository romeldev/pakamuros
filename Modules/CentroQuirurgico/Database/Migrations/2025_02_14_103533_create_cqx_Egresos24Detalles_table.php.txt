<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxEgresos24DetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_Egresos24Detalles', function (Blueprint $table) {
            $table->id('IdDetalle');
            $table->foreignId('IdEgreso')->constrained('EnfEgresos24', 'IdEgreso')->cascadeOnDelete();
            $table->string('Codigo')->nullable()->constrained('EnfBhParametros', 'Codigo');
            $table->string('Descripcion')->nullable();
            $table->string('Valor')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfEgresos24Detalles');
    }
}
