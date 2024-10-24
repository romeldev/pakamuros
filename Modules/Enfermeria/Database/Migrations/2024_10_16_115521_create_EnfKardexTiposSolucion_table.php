<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Models\TipoSolucion;

class CreateEnfKardexTiposSolucionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexTiposSolucion', function (Blueprint $table) {
            $table->id('IdTipoSolucion');
            $table->string('Descripcion');
        });
        TipoSolucion::insert([
            ['Descripcion' => 'Parenterales'],
            ['Descripcion' => 'Hemoderivados'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexTiposSolucion');
    }
}
