<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmTriajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('em_triajes', function (Blueprint $table) {
            $table->id("IdTriaje");
            $table->foreignId('IdIngreso')->constrained('em_ingresos', 'IdIngreso');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('TipoAtencion')->nullable();
            $table->foreignId('IdTipoGravedad')->nullable();
            $table->foreignId('IdServicio')->nullable();
            $table->foreignId('IdCama')->nullable();
            $table->foreignId('IdCausaExternaMorbilidad')->nullable();
            $table->text('MotivoConsulta')->nullable();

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
        Schema::dropIfExists('em_triajes');
    }
}
