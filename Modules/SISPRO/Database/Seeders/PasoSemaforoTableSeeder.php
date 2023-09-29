<?php

namespace Modules\SISPRO\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\PasoSemaforo;

class PasoSemaforoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PasoSemaforo::truncate();
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.PasoSemaforo::tableName().' ON');
        PasoSemaforo::insert($this->data());
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.PasoSemaforo::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdPaso' => 0, 'Descripcion' => 'Paquete en revisión', 'Color' =>  'FFFF00' ],
            [ 'IdPaso' => -1, 'Descripcion' => 'Paquete no recepcionado', 'Color' =>  'FF0000' ],
            [ 'IdPaso' => 1, 'Descripcion' => 'Paquete cargado en BBDD', 'Color' =>  '00FF00' ],
            [ 'IdPaso' => 2, 'Descripcion' => 'Validación de Catalogo', 'Color' =>  '7F00FF' ],
            [ 'IdPaso' => 3, 'Descripcion' => 'Paquete consolidado en BBDD', 'Color' =>  'FF8934' ],
            [ 'IdPaso' => 4, 'Descripcion' => 'Aplicación de Reglas de Consistencia', 'Color' =>  '00FFFF' ],
            [ 'IdPaso' => 5, 'Descripcion' => 'Aplicación de Regla de Validación', 'Color' =>  '0000FF' ],
            [ 'IdPaso' => 6, 'Descripcion' => 'Valorización Bruta (Preliminar).', 'Color' =>  '004040' ],
        ];
    }
}
