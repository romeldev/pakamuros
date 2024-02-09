<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoDocumento;

class TipoDocumentoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.TipoDocumento::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoDocumento::updateOrCreate(
                ['IdTipoDocumento' => $row['IdTipoDocumento']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.TipoDocumento::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdTipoDocumento' => 1, 'Descripcion' => 'DNI' ],
            [ 'IdTipoDocumento' => 2, 'Descripcion' => 'CE' ],
            [ 'IdTipoDocumento' => 3, 'Descripcion' => 'PASS' ],
            [ 'IdTipoDocumento' => 4, 'Descripcion' => 'DIE' ],
            [ 'IdTipoDocumento' => 5, 'Descripcion' => 'S/DOC' ],
        ];
    }
}
