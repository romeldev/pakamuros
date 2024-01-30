<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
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

        DB::unprepared('SET IDENTITY_INSERT '.TipoSeguro::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoSeguro::updateOrCreate(
                ['IdTipoSeguro' => $row['IdTipoSeguro']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.TipoSeguro::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoSeguro' => 1, 'Descripcion' => 'SIS GRATUITO', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 2, 'Descripcion' => 'SIS INDEPENDIENTE', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 3, 'Descripcion' => 'SIS MICROEMPRESAS', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 4, 'Descripcion' => 'SIS EMPRENDEDOR', 'IdFinanciador' => 2 ],
            [ 'IdTipoSeguro' => 5, 'Descripcion' => 'SIS PARA TODOS', 'IdFinanciador' => 2 ],
        ];
    }
}
