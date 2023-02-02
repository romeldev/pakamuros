<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\MotivoInterconsulta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MotivosInterconsultaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.MotivoInterconsulta::tableName().' ON');

        foreach($this->data() as $row)
        {
            MotivoInterconsulta::updateOrCreate(
                [ 'IdMotivoInterconsulta' => $row['IdMotivoInterconsulta'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.MotivoInterconsulta::tableName().' OFF');
    }

    public function data() {
        return [
            [ 'IdMotivoInterconsulta' => 1, 'Descripcion' => 'Opinion y sugerencias EDITADO' ],
            [ 'IdMotivoInterconsulta' => 2, 'Descripcion' => 'Transferencia a su servicio' ],
            [ 'IdMotivoInterconsulta' => 3, 'Descripcion' => 'Procedimientos' ],
            [ 'IdMotivoInterconsulta' => 4, 'Descripcion' => 'Manejo conjunto' ],
            [ 'IdMotivoInterconsulta' => 5, 'Descripcion' => 'Junta medica' ],
        ];
    }
}
