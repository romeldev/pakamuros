<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateRISTiposModalidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('RISTiposModalidades', function (Blueprint $table) {
            $table->id('IdTipoModalidad');
            $table->string('TipoModalidad')->unique();
            $table->string('Descripcion')->nullable();
            $table->boolean('Activo')->default(true);
            $table->boolean('OrdenReqInfSeguro')->default(false)->comment('Las ordenes requieren información del seguro');
            $table->boolean('OrdenReqInfPreAutorizadaSeguro')->default(false)->comment('Las ordenes requieren información pre-autorizada del seguro');
            $table->boolean('OrdenReqDuracion')->default(false)->comment('Las ordenes requieren un tiempo/duración');
            $table->timestamps();
        });

        DB::connection('sigh')->table('RISTiposModalidades')->insert([
            ['TipoModalidad' => 'US', 'Descripcion' => 'Ultrasonido'],
            ['TipoModalidad' => 'CT', 'Descripcion' => 'Tomografía Computarizada'],
            ['TipoModalidad' => 'MG', 'Descripcion' => 'Mamografía'],
            ['TipoModalidad' => 'BD', 'Descripcion' => 'Densitometría Ósea'],
            ['TipoModalidad' => 'CR', 'Descripcion' => 'Radiografía Computarizada'],
            ['TipoModalidad' => 'RF', 'Descripcion' => 'Radiología Fluoroscópica'],
            ['TipoModalidad' => 'XA', 'Descripcion' => 'RAYO X ANGIOGRAFIA'],
            ['TipoModalidad' => 'DX', 'Descripcion' => 'RAYOS X POLYRAD'],
            ['TipoModalidad' => 'DX1', 'Descripcion' => 'RAYOS X SAMSUNG'],
            ['TipoModalidad' => 'DX2', 'Descripcion' => 'DENSITOMETRIA'],
            ['TipoModalidad' => 'DX3', 'Descripcion' => 'RAYOS X'],
            ['TipoModalidad' => 'DX4', 'Descripcion' => 'RAYOS X SIEMENS'],
            ['TipoModalidad' => 'UNKNOWN', 'Descripcion' => 'UNKNOWN'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('RISTiposModalidades');
    }
}
