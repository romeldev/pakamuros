<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoTransporte;

class TipoTransporteTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        // DB::unprepared('SET IDENTITY_INSERT '.TipoTransporte::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoTransporte::updateOrCreate(
                ['Codigo' => $row['Codigo']],
                $row
            );
        }

        // DB::unprepared('SET IDENTITY_INSERT '.TipoTransporte::tableName().' OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "A",
                "Descripcion" => "AEREO"
            ],
            [
                "Codigo" => "F",
                "Descripcion" => "FLUVIAL"
            ],
            [
                "Codigo" => "M",
                "Descripcion" => "MARITIMO"
            ],
            [
                "Codigo" => "T",
                "Descripcion" => "TERRESTRE"
            ]
        ];
    }
}
