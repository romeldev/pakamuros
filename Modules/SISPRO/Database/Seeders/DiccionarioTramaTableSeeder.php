<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;
use Modules\SISPRO\Models\Maestra\DiccionarioTrama;

class DiccionarioTramaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/SISPRO/Database/Seeders/data/DiccionarioTramas.xlsx'));
        $data = $hojas[0];

        $items = $data->map(function($item) {
            return [
                'Grupo' => $item['grupo'],
                'Indice' => $item['numero'],
                'Tamano' => $item['tamano'],
                'Obligatorio' => $item['obligatorio'],
                'Formato' => $item['formato'],
                'Descripcion' => $item['descripcion'],
                'Observacion' => $item['observacion'],
            ];
        })->values()->toArray();

        DiccionarioTrama::truncate();

        foreach($items as $item)
        {
            try {
                DiccionarioTrama::insert($item);
            } catch (\Exception $e) {
                //throw $th;
                dd($e->getMessage(), $item);
            }
        }
    }
}
