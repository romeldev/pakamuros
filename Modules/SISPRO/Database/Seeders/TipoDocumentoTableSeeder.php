<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\TipoDocumento;
use Maatwebsite\Excel\Facades\Excel;


class TipoDocumentoTableSeeder extends Seeder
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
        $data = $hojas[12];


        $items = $data->map(function($item) {
            return [
                'IdTipoDocumento' => $item['coddocidentidad'],
                'Descripcion' => $item['cdescripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TipoDocumento::tableName().' ON');
        foreach($items as $item)
        {
            TipoDocumento::updateOrCreate(['IdTipoDocumento' => $item['IdTipoDocumento']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.TipoDocumento::tableName().' OFF');
    }
}
