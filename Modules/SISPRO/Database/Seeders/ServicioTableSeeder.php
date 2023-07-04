<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Servicio;
use Maatwebsite\Excel\Facades\Excel;


class ServicioTableSeeder extends Seeder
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
        $data = $hojas[6];

        $items = $data->map(function($item) {
            return [
                'IdServicio' => $item['idservicio'],
                'Descripcion' => $item['descripcion'],
                'Hospitalaria' => $item['hospitalaria'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Servicio::tableName().' ON');
        foreach($items as $item)
        {
            Servicio::updateOrCreate(['IdServicio' => $item['IdServicio']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Servicio::tableName().' OFF');
    }
}
