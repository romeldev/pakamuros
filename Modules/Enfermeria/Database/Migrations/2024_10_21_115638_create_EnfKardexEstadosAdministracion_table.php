<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Enfermeria\Models\EstadoAdministracion;

class CreateEnfKardexEstadosAdministracionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexEstadosAdministracion', function (Blueprint $table) {
            $table->id('IdEstado');
            $table->string('Descripcion');
            $table->string('Representacion');
            $table->string('Color');
        });

        EstadoAdministracion::insert([
            ['Descripcion' => 'Cumplimiento', 'Representacion' => '/', 'Color' => 'success'],
            ['Descripcion' => 'Supensión', 'Representacion' => '//', 'Color' => 'warning'],
            ['Descripcion' => 'No cumplimiento', 'Representacion' => '0', 'Color' => 'error'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfKardexEstadosAdministracion');
    }
}
