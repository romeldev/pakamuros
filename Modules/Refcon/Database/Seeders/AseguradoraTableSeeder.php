<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\Aseguradora;

class AseguradoraTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.Aseguradora::tableName().' ON');

        foreach ($this->data() as $aseguradora) {
            Aseguradora::updateOrCreate(
                ['IdAseguradora' => $aseguradora['IdAseguradora']],
                $aseguradora
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.Aseguradora::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdAseguradora' => 1, 'Descripcion' => 'Usuario' ],
            [ 'IdAseguradora' => 2, 'Descripcion' => 'SIS' ],
            [ 'IdAseguradora' => 3, 'Descripcion' => 'Essalud' ],
            [ 'IdAseguradora' => 4, 'Descripcion' => 'SOAT' ],
            [ 'IdAseguradora' => 5, 'Descripcion' => 'FAP' ],
            [ 'IdAseguradora' => 6, 'Descripcion' => 'Sanidad Naval' ],
            [ 'IdAseguradora' => 7, 'Descripcion' => 'Sanidad EP' ],
            [ 'IdAseguradora' => 8, 'Descripcion' => 'Sanidad PNP' ],
            [ 'IdAseguradora' => 9, 'Descripcion' => 'Privados' ],
            [ 'IdAseguradora' => 10, 'Descripcion' => 'Otros' ],
            [ 'IdAseguradora' => 11, 'Descripcion' => 'Exonerados' ],
            [ 'IdAseguradora' => 12, 'Descripcion' => 'Tarifa A' ],
            [ 'IdAseguradora' => 13, 'Descripcion' => 'Tarifa B' ],
            [ 'IdAseguradora' => 14, 'Descripcion' => 'Tarifa C' ],
            [ 'IdAseguradora' => 15, 'Descripcion' => 'Tarifa D' ],
            [ 'IdAseguradora' => 16, 'Descripcion' => 'Tarifa E' ],
            [ 'IdAseguradora' => 17, 'Descripcion' => 'Publico' ],
            [ 'IdAseguradora' => 18, 'Descripcion' => 'Área de Economía' ],
        ];
    }
}
