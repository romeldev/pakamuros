<?php

namespace Modules\Epidemio\Database\Seeders;

use App\Imports\ReadImport;
use App\SIGH\Models\Maestra\GradoInstruccion;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;


class DiabetesTipoGradoInstruccionTableSeeder extends Seeder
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
        $data = $hojas[3];

        $items = $data->map(function($item) {
            return [
                'Codigo' => $item['codigo'],
                'Descripcion' => $item['descripcion'],
                'Pakamuros' => $item['pakamuros'],
            ];
        })->values()->toArray();

        foreach($items as $item)
        {
            $record = GradoInstruccion::where('Descripcion', $item['Pakamuros'])->first();
            if (!$record) continue;
            $record->CodigoDiabetes = $item['Codigo'];
            $record->save();
        }
    }
}
