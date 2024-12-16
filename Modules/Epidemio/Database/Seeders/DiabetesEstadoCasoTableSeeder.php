<?php

namespace Modules\Epidemio\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Epidemio\Models\Diabetes\EstadoCaso;

class DiabetesEstadoCasoTableSeeder extends Seeder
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
        $data = $hojas[11];

        $items = $data->map(function($item) {
            return [
                'Descripcion' => $item['descripcion'],
                'Codigo' => $item['codigo'],
            ];
        })->values()->toArray();

        foreach ($items as $item) {
            if (!$item['Codigo']) continue;
            $record = new EstadoCaso();
            $record->IdEstadoCaso = $item['Codigo'];
            $record->Descripcion = $item['Descripcion'];
            $record->save();
        }
    }
}
