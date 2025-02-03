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
            $table->boolean('Estado')->default(true);
            $table->boolean('RequiereResultado')->default(false);
            $table->boolean('RequiereFrecuencia')->default(false);
        });
        TipoIntervencion::insert([
            ['Descripcion' => 'CATÉTER INTRAVENOSO', 'RequiereResultado' => true, 'RequiereFrecuencia' => false],
            ['Descripcion' => 'SONDA NASOGRÁSTRICA/SONDA OROGÁSTRICA', 'RequiereResultado' => true, 'RequiereFrecuencia' => false],
            ['Descripcion' => 'SONDA VESICAL', 'RequiereResultado' => false, 'RequiereFrecuencia' => false],
            ['Descripcion' => 'OXIGENOTERAPIA', 'RequiereResultado' => false, 'RequiereFrecuencia' => false],
            ['Descripcion' => 'CONTROL DE FUNCIONES VITALES', 'RequiereResultado' => false, 'RequiereFrecuencia' => false],
            ['Descripcion' => 'BALANCE HÍDRICO', 'RequiereResultado' => false, 'RequiereFrecuencia' => false],
            ['Descripcion' => 'HEMOGLUCOTEST', 'RequiereResultado' => true, 'RequiereFrecuencia' => true],
            ['Descripcion' => 'OTROS', 'RequiereResultado' => false, 'RequiereFrecuencia' => false],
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
