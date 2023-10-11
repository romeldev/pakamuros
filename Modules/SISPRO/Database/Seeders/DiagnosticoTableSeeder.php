<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SISPRO\Models\Maestra\Diagnostico;
use Maatwebsite\Excel\Facades\Excel;


class DiagnosticoTableSeeder extends Seeder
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
        $data = $hojas[7];

        $items = $data->map(function($item) {
            // dd($item);
            return [
                'Codigo' => $item['codigo'],
                'Descripcion' => $item['nombre'],
            ];
        })->values()->toArray();

        $blocks = array_chunk($items, 1000);

        // count($blocks);

        Diagnostico::truncate();
        foreach($blocks as $block)
        {
            Diagnostico::insert($block);
        }
    }
}
