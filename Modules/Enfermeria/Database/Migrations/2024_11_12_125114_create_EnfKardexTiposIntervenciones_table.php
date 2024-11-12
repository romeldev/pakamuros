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
            ['Descripcion' => 'CATÉTER INTRAVENOSO'],
            ['Descripcion' => 'SONDA NASOGRÁSTRICA/SONDA OROGÁSTRICA'],
            ['Descripcion' => 'SONDA VESICAL'],
            ['Descripcion' => 'OXIGENOTERAPIA'],
            ['Descripcion' => 'CONTROL DE FUNCIONES VITALES'],
            ['Descripcion' => 'VALANCE HÍDRICO'],
            ['Descripcion' => 'HEMOGLUCOTEST'],
            ['Descripcion' => 'OTROS'],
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
