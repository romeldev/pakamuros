<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaTipoRacion;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DietaTipoRacionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DietaTipoRacion::insert($this->data());
    }

    public function data()
    {
        return [
            [ 'Descripcion' => 'DESAYUNO' ],
            [ 'Descripcion' => 'ALMUERZO' ],
            [ 'Descripcion' => 'CENA' ],
            [ 'Descripcion' => 'MEDIA MAÑANA' ],
            [ 'Descripcion' => 'MEDIA TARDE' ],
            [ 'Descripcion' => 'MEDIA CENA' ],
        ];
    }
}
