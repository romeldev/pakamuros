<?php

namespace Modules\Rehabilitacion\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Rehabilitacion\Models\Terapia;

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

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/Rehabilitacion/Database/Seeders/data/TERAPIA_CATALOGO.xlsx'));

        $data = $hojas[0];

        $items = $data->map(function($item) {
            return [
                'IdTerapia' => $item['idterapia'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.Terapia::tableName().' ON');
        foreach($items as $item)
        {
            Terapia::updateOrCreate(['IdTerapia' => $item['IdTerapia']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.Terapia::tableName().' OFF');
    }
}
