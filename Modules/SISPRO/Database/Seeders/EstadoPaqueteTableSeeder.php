<?php

namespace Modules\SISPRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;

class EstadoPaqueteTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        EstadoPaquete::truncate();
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoPaquete::tableName().' ON');
        EstadoPaquete::insert($this->data());
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.EstadoPaquete::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdEstado' => -1, 'Descripcion' => 'Local', 'Color' =>  '9E9E9E', 'local' => true ],
            [ 'IdEstado' => 0, 'Descripcion' => 'No Encontrado', 'Color' =>  'FF9800', 'local' => false ],
            [ 'IdEstado' => 1, 'Descripcion' => 'Procesando', 'Color' =>  '2196F3', 'local' => false ],
            [ 'IdEstado' => 2, 'Descripcion' => 'Error', 'Color' =>  'F44336', 'local' => false ],
            [ 'IdEstado' => 3, 'Descripcion' => 'Finalizado', 'Color' =>  '4CAF50', 'local' => false ],
        ];
    }
}
