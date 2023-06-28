<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;
use Maatwebsite\Excel\Facades\Excel;


class CondicionMaternaTableSeeder extends Seeder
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
        $data = $hojas[4];


        $items = $data->map(function($item) {
            return [
                'IdCondicionMaterna' => $item['idcondicion'],
                'Descripcion' => $item['nombre'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.CondicionMaterna::tableName().' ON');
        foreach($items as $item)
        {
            CondicionMaterna::updateOrCreate(['IdCondicionMaterna' => $item['IdCondicionMaterna']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.CondicionMaterna::tableName().' OFF');
    }
}
