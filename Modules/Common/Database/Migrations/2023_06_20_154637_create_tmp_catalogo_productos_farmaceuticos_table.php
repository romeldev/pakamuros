<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTmpCatalogoProductosFarmaceuticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tmp_catalogo_productos_farmaceuticos', function (Blueprint $table) {
            $table->id();
            $table->string('cod_sismed')->nullable();
            $table->string('codigo_siga')->nullable();
            $table->string('codigo_atc')->nullable();
            $table->string('cod_unspsc')->nullable();
            $table->string('descripcion_sismed')->nullable();
            $table->string('concentracion')->nullable();
            $table->string('forma_farmaceutica')->nullable();
            $table->string('presentacion')->nullable();
            $table->string('tipo')->nullable();
            $table->string('peti2015')->nullable();
            $table->string('peti2012')->nullable();
            $table->string('peti2010')->nullable();
            $table->string('venta')->nullable();
            $table->string('estado')->nullable();
            $table->string('registro_sanitario')->nullable();
            $table->string('descripcion_siga')->nullable();
            $table->string('unidad_medida_siga')->nullable();
            $table->string('grupo')->nullable();
            $table->string('programas')->nullable();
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
        Schema::dropIfExists('tmp_catalogo_productos_farmaceuticos');
    }
}
