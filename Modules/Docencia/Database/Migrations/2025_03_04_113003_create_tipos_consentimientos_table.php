<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTiposConsentimientosTable extends Migration
{

    public function up()
    {
        Schema::create('DcTiposConsentimiento', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Descripcion');
            $table->string('Abreviatura',80);
            $table->boolean('Activo')->default(true);
        });

        DB::table('DcTiposConsentimiento')->insert($this->data());
    }

    public function down()
    {
        Schema::dropIfExists('DcTiposConsentimiento');
    }

    public function data(){
        return [
            ['Descripcion' => 'CONSENTIMIENTO INFORMADO PARA LAS ACTIVIDADES DE DOCENCIA DURANTE LA ATENCIÓN DE SALUD', 'Abreviatura' => 'DOCENCIA'],
            ['Descripcion' => 'CONSENTIMIENTO DE INFORMACIÓN GENERAL EN PREVENCIÓN DE SEGURIDAD DEL USUARIO EXTERNO', 'Abreviatura' => 'INFORMACIÓN GENERAL'],
        ];
    }
}
