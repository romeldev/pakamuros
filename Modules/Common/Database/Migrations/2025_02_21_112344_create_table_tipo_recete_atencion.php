<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTableTipoReceteAtencion extends Migration
{

    public function up()
    {
        Schema::connection('sigh')->create('TipoRecetaAtencion', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Tipo', 80);
            $table->boolean('Activo')->default(true);
        });

        DB::connection('sigh')->table('TipoRecetaAtencion')->insert([
            ['Tipo'=>'Dosis Unitaria','Activo'=>true],
            ['Tipo'=>'Única Estandarizada','Activo'=>true],
            ['Tipo'=>'Rápida','Activo'=>true],
            ['Tipo'=>'Dispositivos Médicos','Activo'=>true],
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('TipoRecetaAtencion');
    }
}
