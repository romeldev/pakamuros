<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\OrigenPersonal;
use Maatwebsite\Excel\Facades\Excel;


class OrigenPersonalTableSeeder extends Seeder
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
        $data = $hojas[7];


        $items = $data->map(function($item) {
            return [
                'IdOrigenPersonal' => $item['idorigenpersonal'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.OrigenPersonal::tableName().' ON');
        foreach($items as $item)
        {
            OrigenPersonal::updateOrCreate(['IdOrigenPersonal' => $item['IdOrigenPersonal']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.OrigenPersonal::tableName().' OFF');
    }
}
