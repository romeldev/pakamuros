<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Common\Models\TipoRecetaAtencion;

class InsertTipoIntoTipoRecetaAtencionTable extends Migration
{

    public function up()
    {
        TipoRecetaAtencion::create([
            'Tipo' => 'Especial',
            'Activo' => true,
            'Codigo' => 'E',
        ]);
    }

    public function down()
    {
        //TipoRecetaAtencion::where('Codigo', 'E')->first()->delete();
    }
}
