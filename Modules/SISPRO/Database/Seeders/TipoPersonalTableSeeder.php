<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\TipoPersonal;
use Maatwebsite\Excel\Facades\Excel;


class TipoPersonalTableSeeder extends Seeder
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
        $data = $hojas[10];


        $items = $data->map(function($item) {
            return [
                'IdTipoPersonal' => $item['idtipopersalud'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TipoPersonal::tableName().' ON');
        foreach($items as $item)
        {
            TipoPersonal::updateOrCreate(['IdTipoPersonal' => $item['IdTipoPersonal']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TipoPersonal::tableName().' OFF');
    }
}
