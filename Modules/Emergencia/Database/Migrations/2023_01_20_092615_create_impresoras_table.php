<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateImpresorasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Impresoras', function (Blueprint $table) {
            $table->id('IdImpresora');
            $table->string('Nombre')->nullable();
            $table->string('Conexion')->nullable();
            $table->string('TipoConexion')->nullable();
            $table->string('Ancho')->nullable();
            $table->string('Puntos')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Impresoras');
    }
}
