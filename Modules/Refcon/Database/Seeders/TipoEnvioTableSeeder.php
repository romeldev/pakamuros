<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\TipoEnvio;

class TipoEnvioTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        // DB::unprepared('SET IDENTITY_INSERT '.TipoEnvio::tableName().' ON');

        foreach ($this->data() as $row) {
            TipoEnvio::updateOrCreate(
                ['Codigo' => $row['Codigo']],
                $row
            );
        }

        // DB::unprepared('SET IDENTITY_INSERT '.TipoEnvio::tableName().' OFF');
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
