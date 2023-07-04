<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\NivelIE;
use Maatwebsite\Excel\Facades\Excel;


class NivelIeTableSeeder extends Seeder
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
        $data = $hojas[28];


        $items = $data->map(function($item) {
            return [
                'IdNivel' => $item['idnivel'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.NivelIE::tableName().' ON');
        foreach($items as $item)
        {
            NivelIE::updateOrCreate(['IdNivel' => $item['IdNivel']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.NivelIE::tableName().' OFF');
    }
}
