<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaConsistencia;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DietaConsistenciaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        DietaConsistencia::insert($this->data());
    }

    public function data()
    {
        return [
            [ 'Descripcion' => 'COMPLETA' ],
            [ 'Descripcion' => 'BLANDA' ],
            [ 'Descripcion' => 'SEVERA' ],
            [ 'Descripcion' => 'ALIMENTACION' ],
            [ 'Descripcion' => 'COMPLEMENTARIA' ],
            [ 'Descripcion' => 'LICUADO' ],
            [ 'Descripcion' => 'LIQUIDA' ],
            [ 'Descripcion' => 'NUTRICIONAL' ],
            [ 'Descripcion' => 'PARENTERAL' ],
            [ 'Descripcion' => 'NPO(NADA POR VIA ORAL)' ],
        ];
    }
}
