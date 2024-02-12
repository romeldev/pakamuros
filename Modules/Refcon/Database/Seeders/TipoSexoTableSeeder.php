<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoSexo;

class TipoSexoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.TipoSexo::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoSexo::updateOrCreate(
                ['IdTipoSexo' => $row['IdTipoSexo']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.TipoSexo::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoSexo' => 1, 'Codigo' => 'M', 'Descripcion' => 'MASCULINO' ],
            [ 'IdTipoSexo' => 2, 'Codigo' => 'F', 'Descripcion' => 'FEMENINO' ],
        ];
    }
}
