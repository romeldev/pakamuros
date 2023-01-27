<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaTipo1;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DietaTipo1TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DietaTipo1::insert($this->data());
    }

    public function data()
    {
        return [
            [ 'Descripcion' => 'TIPO 1A' ],
            [ 'Descripcion' => 'TIPO 1B' ],
            [ 'Descripcion' => 'TIPO 1C' ],
        ];
    }
}
