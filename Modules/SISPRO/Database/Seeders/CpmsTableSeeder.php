<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SISPRO\Models\Maestra\Cpms;
use Maatwebsite\Excel\Facades\Excel;


class CpmsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // expandir la memoria de ejecucion de php a 1G
        ini_set('memory_limit', '-1');

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/SISPRO/Database/Seeders/data/CATALOGO_SIS.xlsx'));
        $data = $hojas[12];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['codigo'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        $blocks = array_chunk($items, 1000);

        // count($blocks);

        Cpms::truncate();
        foreach($blocks as $block)
        {
            Cpms::insert($block);
        }
    }
}
