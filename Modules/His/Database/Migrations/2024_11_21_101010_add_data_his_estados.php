<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddDataHisEstados extends Migration
{

    public function up()
    {
        DB::table('HisEstados')->insert([
            ['Descripcion' => 'Abierto', 'Color' => '#9E9E9E'],
            ['Descripcion' => 'Cerrado', 'Color' => '#2196F3'],
            ['Descripcion' => 'Enviado', 'Color' => '#4CAF50'],
            ['Descripcion' => 'Observado', 'Color' => '#F44336'],
        ]);
    }

    public function down()
    {
        DB::table('HisEstados')->delete();
    }
}
