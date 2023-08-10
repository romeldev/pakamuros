<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuasResponsablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fuas_responsables', function (Blueprint $table) {
            $table->foreignId('IdFua')->constrained('fuas', 'IdFua');
            $table->foreignId('IdEmpleado');
            $table->foreignId('IdTipoDocumento');
            $table->string('NumeroDocumento');
            $table->string('IdTipoPersonal');
            $table->string('IdEspecialidad')->nullable();
            $table->integer('EsEgresado');
            $table->string('Colegiatura')->nullable();
            $table->string('Rne')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fuas_responsables');
    }
}
