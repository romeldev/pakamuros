<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Sexo;
use Maatwebsite\Excel\Facades\Excel;


class SexoTableSeeder extends Seeder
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
        $data = $hojas[2];


        $items = $data->map(function($item) {
            return [
                'IdSexo' => $item['idsexo'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Sexo::tableName().' ON');
        foreach($items as $item)
        {
            Sexo::updateOrCreate(['IdSexo' => $item['IdSexo']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Sexo::tableName().' OFF');
    }
}
