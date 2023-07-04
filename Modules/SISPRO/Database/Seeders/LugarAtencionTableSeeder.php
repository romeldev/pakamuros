<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\LugarAtencion;
use Maatwebsite\Excel\Facades\Excel;


class LugarAtencionTableSeeder extends Seeder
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
        $data = $hojas[14];


        $items = $data->map(function($item) {
            return [
                'IdLugarAtencion' => $item['idlugar'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.LugarAtencion::tableName().' ON');
        foreach($items as $item)
        {
            LugarAtencion::updateOrCreate(['IdLugarAtencion' => $item['IdLugarAtencion']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.LugarAtencion::tableName().' OFF');
    }
}
