<?php

namespace Modules\SISPRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;

class EstadoEnvioTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EstadoEnvio::truncate();
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoEnvio::tableName().' ON');
        EstadoEnvio::insert($this->data());
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoEnvio::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdEstado' => -1, 'Descripcion' => 'Pediente', 'Color' =>  '9E9E9E', 'local' => true ],
            [ 'IdEstado' => 0, 'Descripcion' => 'Datos exitosos', 'Color' =>  '4CAF50', 'local' => false ],
            [ 'IdEstado' => 1, 'Descripcion' => 'Error funcional', 'Color' =>  'F44336', 'local' => false ],
            [ 'IdEstado' => 15, 'Descripcion' => 'Sin permisos', 'Color' =>  'F44336', 'local' => false ],
            [ 'IdEstado' => 300, 'Descripcion' => 'Header invalido', 'Color' =>  'F44336', 'local' => false ],
        ];
    }
}
