<?php

namespace Modules\Epidemio\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Admision\TipoDocIdentidad;


class TipoDocumentoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/Epidemio/Database/Seeders/Data/TablasEpidemiologia.xlsx'));
        $data = $hojas[1];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['Codigo'],
                'Descripcion' => $item['Descripcion'],
            ];
        })->values()->toArray();

        foreach($items as $item)
        {
            $doc = TipoDocIdentidad::where('Descripcion', $item['Descripcion'])->first();
            if (!$doc) continue;
            $doc->CodigoEpidemio = $item['Codigo'];
            $doc->save();
        }
    }
}
