<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Disa;
use Maatwebsite\Excel\Facades\Excel;


class DisaTableSeeder extends Seeder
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
        $data = $hojas[0];


        $items = $data->map(function($item) {
            return [
                'IdDisa' => $item['iddisa'],
                'Descripcion' => $item['descripcionrenaes'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Disa::tableName().' ON');
        foreach($items as $item)
        {
            Disa::updateOrCreate(['IdDisa' => $item['IdDisa']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Disa::tableName().' OFF');
    }
}
