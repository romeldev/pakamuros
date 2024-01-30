<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoRegistro;

class TipoRegistroTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.TipoRegistro::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoRegistro::updateOrCreate(
                ['IdTipoRegistro' => $row['IdTipoRegistro']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.TipoRegistro::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoRegistro' => 1, 'Descripcion' => 'SIHCE Primer Nivel' ],
            [ 'IdTipoRegistro' => 2, 'Descripcion' => 'SIHCE Hospitalario' ],
            [ 'IdTipoRegistro' => 3, 'Descripcion' => 'Refcon' ],
            [ 'IdTipoRegistro' => 4, 'Descripcion' => 'SIHCE Externos' ],
            [ 'IdTipoRegistro' => 5, 'Descripcion' => 'Proceso RENIEC' ],
            [ 'IdTipoRegistro' => 6, 'Descripcion' => 'Teleatiendo' ],
        ];
    }
}
