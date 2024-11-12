<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Models\TipoIntervencion;

class CreateEnfKardexTiposIntervencionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexTiposIntervenciones', function (Blueprint $table) {
            $table->id('IdTipoIntervencion');
            $table->string('Descripcion');
        });
        TipoIntervencion::insert([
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
        Schema::dropIfExists('EnfKardexTiposIntervenciones');
    }
}
