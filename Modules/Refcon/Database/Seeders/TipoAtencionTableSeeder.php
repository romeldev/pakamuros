<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoAtencion;

class TipoAtencionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        // DB::unprepared('SET IDENTITY_INSERT '.TipoAtencion::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoAtencion::updateOrCreate(
                ['Codigo' => $row['Codigo']],
                $row
            );
        }

        // DB::unprepared('SET IDENTITY_INSERT '.TipoAtencion::tableName().' OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "R",
                "Descripcion" => "REFERENCIA"
            ],
            [
                "Codigo" => "C",
                "Descripcion" => "CONTRAREFERENCIA"
            ],
        ];
    }
}
