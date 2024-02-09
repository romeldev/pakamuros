<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\CondicionPaciente;

class CondicionPacienteTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        // DB::unprepared('SET IDENTITY_INSERT '.CondicionPaciente::tableName().' ON');

        foreach ($this->data() as $row) {
            CondicionPaciente::updateOrCreate(
                ['Codigo' => $row['Codigo']],
                $row
            );
        }

        // DB::unprepared('SET IDENTITY_INSERT '.CondicionPaciente::tableName().' OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "E",
                "Descripcion" => "ESTABLE"
            ],
            [
                "Codigo" => "G",
                "Descripcion" => "GRAVE"
            ],
            [
                "Codigo" => "M",
                "Descripcion" => "MAL ESTADO"
            ]
        ];
    }
}
