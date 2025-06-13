<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxSignosVitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      if (!Schema::hasTable('cqx_signos_vitales')) {
        Schema::create('cqx_signos_vitales', function (Blueprint $table) {
            $table->id('IdSignoVital');
            $table->foreignId('IdAtencion');
            $table->string('Presion')->nullable();
            $table->string('Tem')->nullable();
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Pulso')->nullable();
            $table->string('Sato2')->nullable();
            $table->string('Fc')->nullable();
            $table->string('Fr')->nullable();
            $table->foreignId('IdUsuario');
            $table->datetime('Fecha');
            $table->datetime('FechaCreacion');
            $table->foreignId('IdEstanciaHospitalaria');
            $table->string('Pab',7)->nullable();
            $table->string('Temp')->nullable(); // 
            $table->string('Ekg', 50)->nullable(); // Si almacena texto
            $table->foreignId('IdTipoRespiracion')->nullable();
            $table->decimal('Pam',5,2)->nullable(); // Nivel de CO2
          //  $table->tinyInteger('Pam')->nullable(); // Presión Arterial Media
            $table->decimal('Sc',5,2)->nullable(); // Nivel de CO2
            $table->string('Pvc', 50)->nullable(); // Si almacena texto
            $table->string('Biss', 50)->nullable(); // Si almacena texto
            $table->string('Co2', 50)->nullable(); // Si almacena texto
          //  $table->decimal('Pvc', 5, 2)->nullable(); // Presión Venosa Central
           // $table->tinyInteger('Biss')->nullable(); // Índice Bispectral (0-100)
          //  $table->decimal('Co2', 5, 2)->nullable(); // Presión Venosa Central
            $table->boolean('EnProceso')->default(false);







          });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_signos_vitales');
    }
}
