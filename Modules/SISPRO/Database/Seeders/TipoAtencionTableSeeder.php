<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\TipoAtencion;
use Maatwebsite\Excel\Facades\Excel;


class TipoAtencionTableSeeder extends Seeder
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
        $data = $hojas[3];


        $items = $data->map(function($item) {
            return [
                'IdTipoAtencion' => $item['codate'],
                'Descripcion' => $item['nombre'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TipoAtencion::tableName().' ON');
        foreach($items as $item)
        {
            TipoAtencion::updateOrCreate(['IdTipoAtencion' => $item['IdTipoAtencion']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TipoAtencion::tableName().' OFF');
    }
}
