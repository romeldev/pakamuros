<?php

use Illuminate\Database\Migrations\Migration;
use Modules\His\Models\HisEstado;

class AddNewEstadoInHisEstados extends Migration
{

    public function up()
    {
        HisEstado::create(['Descripcion' => 'Subsanado', 'Color' => '#FF9800']);
    }

    public function down()
    {
        HisEstado::where('Descripcion', 'Subsanado')->first()->delete();
    }
}
