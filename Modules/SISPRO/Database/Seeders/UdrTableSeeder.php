<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Udr;
use Maatwebsite\Excel\Facades\Excel;


class UdrTableSeeder extends Seeder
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
        $data = $hojas[20];


        $items = $data->map(function($item) {
            return [
                'IdUdr' => $item['idodsis'],
                'Descripcion' => $item['descripcion'],
                'IdDisa' => $item['iddisa'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Udr::tableName().' ON');
        foreach($items as $item)
        {
            Udr::updateOrCreate(['IdUdr' => $item['IdUdr']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Udr::tableName().' OFF');
    }
}
