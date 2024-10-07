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
        Schema::create('EnfKardexRegistros', function (Blueprint $table) {
            $table->id('IdRegistro');
            $table->unsignedBigInteger('IdKardex');
            $table->integer('Edad')->nullable();
            $table->unsignedBigInteger('IdTipoEdad')->nullable();
            $table->string('Peso')->nullable();
            $table->unsignedInteger('IdFuenteFinanciamiento');
            $table->unsignedInteger('IdTipoFinanciamiento');
            $table->string('CodigoAsegurado')->nullable();
            $table->longText('Diagnosticos')->nullable();
            $table->foreignId('IdGradoDependencia')->nullable()->references('IdGradoDependencia')->on('EnfKardexGradosDependencia');
            $table->longText('Dieta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexRegistros');
    }
}
