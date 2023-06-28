<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\ModalidadAtencion;
use Maatwebsite\Excel\Facades\Excel;


class ModalidadAtencionTableSeeder extends Seeder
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
        $data = $hojas[5];

        $items = $data->map(function($item) {
            return [
                'IdModalidadAtencion' => $item['idmodalidad'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.ModalidadAtencion::tableName().' ON');
        foreach($items as $item)
        {
            ModalidadAtencion::updateOrCreate(['IdModalidadAtencion' => $item['IdModalidadAtencion']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.ModalidadAtencion::tableName().' OFF');
    }
}
