<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFarmMotivosDevolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FarmMotivosDevoluciones', function (Blueprint $table) {
            $table->id('IdMotivoDevolucion');
            $table->string('Descripcion', 255)->unique();
            $table->string('Abreviatura', 50)->unique();
            $table->boolean('Activo')->default(true);
        });

        DB::connection('sigh')->table('FarmMotivosDevoluciones')->insert([
            ['Descripcion' => 'Alta', 'Abreviatura' => 'A'],
            ['Descripcion' => 'Cambio Tratamiento', 'Abreviatura' => 'C.T.'],
            ['Descripcion' => 'Medicamento Incorrecto', 'Abreviatura' => 'M.I.'],
            ['Descripcion' => 'Muerte', 'Abreviatura' => 'M'],
            ['Descripcion' => 'No Utilizado', 'Abreviatura' => 'N.U.'],
            ['Descripcion' => 'Referido', 'Abreviatura' => 'REF'],
            ['Descripcion' => 'Por Razón Necesaria', 'Abreviatura' => 'PRN'],
            ['Descripcion' => 'Reacciónes Adversas a un Medicamento', 'Abreviatura' => 'R'],
            ['Descripcion' => 'Suspendido', 'Abreviatura' => 'S'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FarmMotivosDevoluciones');
    }
}
