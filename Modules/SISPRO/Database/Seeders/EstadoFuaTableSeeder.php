<?php

namespace Modules\SISPRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\EstadoFua;

class EstadoFuaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EstadoFua::query()->delete();
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoFua::tableName().' ON');
        EstadoFua::insert($this->data());
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoFua::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdEstado' => 1, 'Descripcion' => 'Abierto', 'Color' =>  '9E9E9E' ],
            [ 'IdEstado' => 2, 'Descripcion' => 'Cerrado', 'Color' =>  '2196F3' ],
            [ 'IdEstado' => 3, 'Descripcion' => 'Empaquetado', 'Color' =>  'FF9800' ],
            [ 'IdEstado' => 4, 'Descripcion' => 'Enviado', 'Color' =>  '4CAF50' ],
            [ 'IdEstado' => 5, 'Descripcion' => 'Observado', 'Color' =>  'F44336' ],
        ];
    }
}
