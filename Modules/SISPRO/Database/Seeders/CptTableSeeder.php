<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SISPRO\Models\Maestra\Cpt;
use Maatwebsite\Excel\Facades\Excel;


class CptTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        ini_set('memory_limit', '-1');

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/SISPRO/Database/Seeders/data/CATALOGO_SIS.xlsx'));
        $data = $hojas[11];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['codigo'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        $blocks = array_chunk($items, 1000);

        // count($blocks);

        Cpt::truncate();
        foreach($blocks as $block)
        {
            Cpt::insert($block);
        }
    }
}
