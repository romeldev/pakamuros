<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInterLabDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('InterLabDetalle', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('identificador')->constrained('InterLabCabecera', 'identificador');
            $table->string('cptCodigo', 20);
            $table->string('cpt');
            $table->string('DNI', 11)->nullable();
            $table->dateTime('FechaHoraResultado')->nullable();
            $table->string('Grupo', 100)->nullable();
            $table->string('item', 100)->nullable();
            $table->string('itemResultado', 500)->nullable();
            $table->string('itemReferencia', 100)->nullable();
            $table->string('itemMetodo', 50)->nullable();
            $table->integer('idEstado')->nullable();
            $table->string('und', 50)->nullable();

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
        Schema::dropIfExists('InterLabDetalle');
    }
}
