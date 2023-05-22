<?php

namespace Modules\ConsultaExterna\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\ConsultaExterna\Models\Terapia;

class TerapiaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/ConsultaExterna/Database/Seeders/data/TERAPIA_CATALOGO.xlsx'));

        $data = $hojas[1]; // Hoja 2: Terapias

        $items = $data->map(function($item) {
            $x = [
                'IdTerapia' => $item['idterapia'],
                'Descripcion' => $item['descripcion'],
                'Codigo' => $item['codigo'],
                'IdTipoTerapia' => $item['idtipoterapia'],
            ];
            return $x;
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.Terapia::tableName().' ON');
        foreach($items as $item)
        {
            Terapia::updateOrCreate(['IdTerapia' => $item['IdTerapia']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.Terapia::tableName().' OFF');
    }
}
