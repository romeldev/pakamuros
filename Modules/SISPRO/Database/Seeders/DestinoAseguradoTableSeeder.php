<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\DestinoAsegurado;
use Maatwebsite\Excel\Facades\Excel;


class DestinoAseguradoTableSeeder extends Seeder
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
        $data = $hojas[15];


        $items = $data->map(function($item) {
            return [
                'IdDestinoAsegurado' => $item['coddestino'],
                'Descripcion' => $item['nombre'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.DestinoAsegurado::tableName().' ON');
        foreach($items as $item)
        {
            DestinoAsegurado::updateOrCreate(['IdDestinoAsegurado' => $item['IdDestinoAsegurado']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.DestinoAsegurado::tableName().' OFF');
    }
}
