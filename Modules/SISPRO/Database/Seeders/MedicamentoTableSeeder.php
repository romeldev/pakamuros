<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\SISPRO\Models\Maestra\Medicamento;
use Maatwebsite\Excel\Facades\Excel;


class MedicamentoTableSeeder extends Seeder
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
        $data = $hojas[9];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['codigo'],
                'Nombre' => $item['nombre'],
                'Presentacion' => $item['presentacion'],
                'Concentracion' => $item['concentracion'],
                'FormaFarmaceutica' => $item['forma_farmac'],
            ];
        })->values()->toArray();

        $blocks = array_chunk($items, 400);

        // count($blocks);

        Medicamento::truncate();
        foreach($blocks as $block)
        {
            Medicamento::insert($block);
        }
    }
}
