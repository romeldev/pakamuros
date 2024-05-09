<?php

namespace Modules\Epidemio\Database\Seeders;

use App\Imports\ReadImport;
use App\SIGH\Models\Maestra\Pais;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;


class DiabetesPaisTableSeeder extends Seeder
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
        $data = $hojas[2];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['codigo'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        foreach ($items as $item) {
            $pais = Pais::where('Nombre', $item['Descripcion'])->first();
            if (!$pais) continue;
            $pais->CodigoDiabetes = $item['Codigo'];
            $pais->save();
        }
    }
}
