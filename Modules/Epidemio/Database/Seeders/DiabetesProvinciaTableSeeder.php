<?php

namespace Modules\Epidemio\Database\Seeders;

use App\Imports\ReadImport;
use App\SIGH\Models\Maestra\Provincia;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;


class DiabetesProvinciaTableSeeder extends Seeder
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
        $data = $hojas[5];

        $items = $data->map(function($item) {
            return [
                'Descripcion' => $item['descripcion'],
                'Codigo' => str_pad($item['codigo'], 4, '0', STR_PAD_LEFT),
            ];
        })->values()->toArray();

        foreach ($items as $item) {
            $record = Provincia::where('Nombre', $item['Descripcion'])->first();
            if (!$record) continue;
            $record->CodigoDiabetes = $item['Codigo'];
            $record->save();
        }
    }
}
