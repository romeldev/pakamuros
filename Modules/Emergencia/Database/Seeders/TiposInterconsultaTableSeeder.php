<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\TipoInterconsulta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposInterconsultaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.TipoInterconsulta::tableName().' ON');

        foreach($this->data() as $row)
        {
            TipoInterconsulta::updateOrCreate(
                [ 'IdTipoInterconsulta' => $row['IdTipoInterconsulta'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.TipoInterconsulta::tableName().' OFF');
    }

    public function data() {
        return [
            [ 'IdTipoInterconsulta' => 1, 'Descripcion' => 'PRESENCIAL' ],
            [ 'IdTipoInterconsulta' => 2, 'Descripcion' => 'TELEMEDICINA' ],
        ];
    }
}
