<?php

namespace Modules\Epidemio\Database\Seeders;

use App\Imports\ReadImport;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\Provincia;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;


class DistritoTableSeeder extends Seeder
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
        $data = $hojas[8];

        $items = $data->map(function($item) {
            return [
                'Descripcion' => $item['descripcion'],
                'Codigo' => str_pad($item['codigo'], 6, '0', STR_PAD_LEFT),
            ];
        })->values()->toArray();

        foreach ($items as $item) {
            $record = Distrito::where('Nombre', $item['Descripcion'])->first();
            if (empty($record)) continue;
            $record->CodigoEpidemio = $item['Codigo'];
            $record->save();
        }
    }
}
