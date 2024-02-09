<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\Colegio;

class ColegioTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        DB::unprepared('SET IDENTITY_INSERT '.Colegio::tableName().' ON');

        foreach ($this->data() as $row) {
            Colegio::updateOrCreate(
                ['IdColegio' => $row['IdColegio']],
                $row
            );
        }

        DB::unprepared('SET IDENTITY_INSERT '.Colegio::tableName().' OFF');
    }

    public function data()
    {
        return [
            [ 'IdColegio' => 0,	'Descripcion' => 'PERSONAL DE SALUD SIN COLEGIATURA' ],
            [ 'IdColegio' => 1,	'Descripcion' => 'COLEGIO MEDICO DE PERU' ],
            [ 'IdColegio' => 2,	'Descripcion' => 'COLEGIO QUIMICO FARMACEUTICO DEL PERU' ],
            [ 'IdColegio' => 3,	'Descripcion' => 'COLEGIO ODONTOLOGICO DEL PERU' ],
            [ 'IdColegio' => 4,	'Descripcion' => 'COLEGIO DE BIOLOGOS DEL PERU' ],
            [ 'IdColegio' => 5,	'Descripcion' => 'COLEGIO DE OBSTETRICES DEL PERU' ],
            [ 'IdColegio' => 6,	'Descripcion' => 'COLEGIO DE ENFERMEROS DEL PERU' ],
            [ 'IdColegio' => 7,	'Descripcion' => 'COLEGIO DE TRABAJADORES SOCIALES DEL PERU' ],
            [ 'IdColegio' => 8,	'Descripcion' => 'COLEGIO DE PSICOLOGOS DEL PERU' ],
            [ 'IdColegio' => 9,	'Descripcion' => 'COLEGIO TECNOLOGO MEDICO DEL PERU' ],
            [ 'IdColegio' => 10, 'Descripcion' => 'COLEGIO DE NUTRICIONISTAS DEL PERU' ],
            [ 'IdColegio' => 11, 'Descripcion' => 'COLEGIO MEDICO VETERINARIO DEL PERU' ],
        ];
    }
}
