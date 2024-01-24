<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Refcon\Models\TipoSeguro;

class TipoSeguroTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        TipoSeguro::insert($this->data());
    }

    public function data()
    {
        return [
            [ 'IdTipoSeguro' => '01', 'Descripcion' => 'SIS GRATUITO', 'IdAseguradora' => 3 ],
            [ 'IdTipoSeguro' => '02', 'Descripcion' => 'SIS INDEPENDIENTE', 'IdAseguradora' => 3 ],
            [ 'IdTipoSeguro' => '03', 'Descripcion' => 'SIS MICROEMPRESAS', 'IdAseguradora' => 3 ],
            [ 'IdTipoSeguro' => '04', 'Descripcion' => 'SIS EMPRENDEDOR', 'IdAseguradora' => 3 ],
            [ 'IdTipoSeguro' => '05', 'Descripcion' => 'SIS PARA TODOS', 'IdAseguradora' => 3 ],
        ];
    }
}
