<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\DietaTipo2;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DietaTipo2TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DietaTipo2::insert($this->data());
    }

    public function data()
    {
        return [
            [ 'Descripcion' => 'TIPO 2A' ],
            [ 'Descripcion' => 'TIPO 2B' ],
            [ 'Descripcion' => 'TIPO 2C' ],
        ];
    }
}
