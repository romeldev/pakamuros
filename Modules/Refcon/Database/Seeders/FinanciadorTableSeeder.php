<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\Financiador;

class FinanciadorTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.Financiador::tableName().' ON');

        foreach ($this->data() as $row) {
            Financiador::updateOrCreate(
                ['IdFinanciador' => $row['IdFinanciador']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.Financiador::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdFinanciador' => 1, 'Descripcion' => 'Usuario' ],
            [ 'IdFinanciador' => 2, 'Descripcion' => 'SIS' ],
            [ 'IdFinanciador' => 3, 'Descripcion' => 'Essalud' ],
            [ 'IdFinanciador' => 4, 'Descripcion' => 'SOAT' ],
            [ 'IdFinanciador' => 5, 'Descripcion' => 'FAP' ],
            [ 'IdFinanciador' => 6, 'Descripcion' => 'Sanidad Naval' ],
            [ 'IdFinanciador' => 7, 'Descripcion' => 'Sanidad EP' ],
            [ 'IdFinanciador' => 8, 'Descripcion' => 'Sanidad PNP' ],
            [ 'IdFinanciador' => 9, 'Descripcion' => 'Privados' ],
            [ 'IdFinanciador' => 10, 'Descripcion' => 'Otros' ],
            [ 'IdFinanciador' => 11, 'Descripcion' => 'Exonerados' ],
            [ 'IdFinanciador' => 12, 'Descripcion' => 'Tarifa A' ],
            [ 'IdFinanciador' => 13, 'Descripcion' => 'Tarifa B' ],
            [ 'IdFinanciador' => 14, 'Descripcion' => 'Tarifa C' ],
            [ 'IdFinanciador' => 15, 'Descripcion' => 'Tarifa D' ],
            [ 'IdFinanciador' => 16, 'Descripcion' => 'Tarifa E' ],
            [ 'IdFinanciador' => 17, 'Descripcion' => 'Publico' ],
            [ 'IdFinanciador' => 18, 'Descripcion' => 'Área de Economía' ],
        ];
    }
}
