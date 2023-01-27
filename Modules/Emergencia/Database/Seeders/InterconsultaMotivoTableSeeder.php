<?php

namespace Modules\Emergencia\Database\Seeders;

use App\SIGH\Models\Maestra\InterconsultaMotivo;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class InterconsultaMotivoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Model::unguard();

        DB::unprepared('SET IDENTITY_INSERT '.InterconsultaMotivo::tableName().' ON');

        foreach($this->data() as $row)
        {
            InterconsultaMotivo::updateOrCreate(
                [ 'IdInterconsultaMotivo' => $row['IdInterconsultaMotivo'] ],
                $row
            );
        }
        DB::unprepared('SET IDENTITY_INSERT '.InterconsultaMotivo::tableName().' OFF');
    }

    public function data() {
        return [
            [ 'IdInterconsultaMotivo' => 1, 'Descripcion' => 'Opinion y sugerencias EDITADO' ],
            [ 'IdInterconsultaMotivo' => 2, 'Descripcion' => 'Transferencia a su servicio' ],
            [ 'IdInterconsultaMotivo' => 3, 'Descripcion' => 'Procedimientos' ],
            [ 'IdInterconsultaMotivo' => 4, 'Descripcion' => 'Manejo conjunto' ],
            [ 'IdInterconsultaMotivo' => 5, 'Descripcion' => 'Junta medica' ],
        ];
    }
}
