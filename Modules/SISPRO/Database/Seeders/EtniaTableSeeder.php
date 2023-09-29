<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Etnia;
use Maatwebsite\Excel\Facades\Excel;


class EtniaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/SISPRO/Database/Seeders/data/CATALOGO_SIS.xlsx'));
        $data = $hojas[23];

        $items = $data->map(function($item) {
            return [
                'IdEtnia' => $item['idetnia'],
                'Descripcion' => $item['descripcion'],
                'OtraDenominacion' => $item['otradenominacion'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Etnia::tableName().' ON');
        foreach($items as $item)
        {
            Etnia::updateOrCreate(['IdEtnia' => $item['IdEtnia']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Etnia::tableName().' OFF');
    }
}
