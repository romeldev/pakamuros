<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\TurnoIe;
use Maatwebsite\Excel\Facades\Excel;


class TurnoIeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/SISPRO/Database/Seeders/data/CATALOGOS_v3.xlsx'));
        $data = $hojas[24];


        $items = $data->map(function($item) {
            return [
                'IdTurno' => $item['idturno'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TurnoIe::tableName().' ON');
        foreach($items as $item)
        {
            TurnoIe::updateOrCreate(['IdTurno' => $item['IdTurno']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TurnoIe::tableName().' OFF');
    }
}
