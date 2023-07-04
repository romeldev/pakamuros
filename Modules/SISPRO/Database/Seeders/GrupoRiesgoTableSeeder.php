<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\GrupoRiesgo;
use Maatwebsite\Excel\Facades\Excel;


class GrupoRiesgoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/SISPRO/Database/Seeders/data/CATALOGO_SIS.xlsx'));
        $data = $hojas[25];


        $items = $data->map(function($item) {
            return [
                'IdGrupoRiesgo' => $item['codigo'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.GrupoRiesgo::tableName().' ON');
        foreach($items as $item)
        {
            GrupoRiesgo::updateOrCreate(['IdGrupoRiesgo' => $item['IdGrupoRiesgo']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.GrupoRiesgo::tableName().' OFF');
    }
}
