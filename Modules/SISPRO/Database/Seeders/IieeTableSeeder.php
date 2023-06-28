<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Iiee;
use Maatwebsite\Excel\Facades\Excel;


class IieeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/SISPRO/Database/Seeders/data/CATALOGOS_v3.xlsx'));
        $data = $hojas[21];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['codigomodular'],
                'Descripcion' => $item['nombreie'],
            ];
        })->values()->toArray();

        $blocks = array_chunk($items, 1000);

        // count($blocks);

        Iiee::truncate();
        foreach($blocks as $block)
        {
            Iiee::insert($block);
        }

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Iiee::tableName().' ON');
        // foreach($items as $item)
        // {
        //     Iiee::updateOrCreate(['IdIiee' => $item['IdIiee']], $item);
        // }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Iiee::tableName().' OFF');
    }
}
