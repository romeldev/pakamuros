<?php

namespace Modules\Refcon\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Refcon\Models\UnidadTiempo;

class UnidadTiempoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();


        // DB::unprepared('SET IDENTITY_INSERT '.UnidadTiempo::tableName().' ON');

        foreach ($this->data() as $row) {
            UnidadTiempo::updateOrCreate(
                ['Codigo' => $row['Codigo']],
                $row
            );
        }

        // DB::unprepared('SET IDENTITY_INSERT '.UnidadTiempo::tableName().' OFF');
    }

    public function data()
    {
        return [
            [
                "Codigo" => "31",
                "Descripcion" => "DÍA"
            ],
            [
                "Codigo" => "81",
                "Descripcion" => "HORA"
            ],
            [
                "Codigo" => "82",
                "Descripcion" => "MES"
            ],
            [
                "Codigo" => "83",
                "Descripcion" => "AÑO"
            ],
            [
                "Codigo" => "84",
                "Descripcion" => "MINUTO"
            ],
            [
                "Codigo" => "85",
                "Descripcion" => "SEGUNDO"
            ],
        ];
    }
}
