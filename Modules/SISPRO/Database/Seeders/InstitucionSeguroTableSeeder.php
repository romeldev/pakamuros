<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\InstitucionSeguro;
use Maatwebsite\Excel\Facades\Excel;


class InstitucionSeguroTableSeeder extends Seeder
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
        $data = $hojas[21];


        $items = $data->map(function($item) {
            return [
                'IdInstitucionSeguro' => $item['codinstitucion'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.InstitucionSeguro::tableName().' ON');
        foreach($items as $item)
        {
            InstitucionSeguro::updateOrCreate(['IdInstitucionSeguro' => $item['IdInstitucionSeguro']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.InstitucionSeguro::tableName().' OFF');
    }
}
