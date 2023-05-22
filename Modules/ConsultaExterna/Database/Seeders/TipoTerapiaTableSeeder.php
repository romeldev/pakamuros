<?php

namespace Modules\ConsultaExterna\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\ConsultaExterna\Models\TipoTerapia;

class TipoTerapiaTableSeeder extends Seeder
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

        $data = $hojas[0]; // Hoja 1: TiposTerapias

        $items = $data->map(function($item) {
            return [
                'IdTipoTerapia' => $item['idtipoterapia'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.TipoTerapia::tableName().' ON');
        foreach($items as $item)
        {
            TipoTerapia::updateOrCreate(['IdTipoTerapia' => $item['IdTipoTerapia']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.TipoTerapia::tableName().' OFF');
    }
}
