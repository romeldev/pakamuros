<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmSignosVitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_signos_vitales', function (Blueprint $table) {
            $table->id("IdSigno");
            $table->foreignId('IdIngreso')->constrained('em_ingresos', 'IdIngreso');
            $table->string('Presion')->nullable();
            $table->string('Temp')->nullable();
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Pulso')->nullable();
            $table->string('Sato2')->nullable();
            $table->string('Fc')->nullable();
            $table->string('Fr')->nullable();
            
            $table->foreignId('IdUsuario')->nullable();
            $table->datetime('FechaCreacion')->nullable();
            $table->datetime('FechaEdicion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('em_signos_vitales');
    }
}
