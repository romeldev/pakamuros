<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\NicCampo;

class NicCampoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/Enfermeria/Database/Seeders/data/DX-NOC-NIC.xlsx'));

        $dataNoc = $hojas[2]; // Hoja 3: NIC

        $items = $dataNoc->whereNotNull('nombrecampo')->where('nombrecampo', '<>', '')->map(function($item) {
            return [
                'IdCampo' => $item['idcampo'],
                'Nombre' => $item['nombrecampo'],
                'Descripcion' => $item['descripcioncampo'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.NicCampo::tableName().' ON');
        foreach($items as $item)
        {
            NicCampo::updateOrCreate(['IdCampo' => $item['IdCampo']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.NicCampo::tableName().' OFF');
    }
}
