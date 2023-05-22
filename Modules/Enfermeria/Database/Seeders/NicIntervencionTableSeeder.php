<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\NicIntervencion;

class NicIntervencionTableSeeder extends Seeder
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

        $items = $dataNoc->map(function($item) {
            return [
                'IdIntervencion' => $item['idintervencion'],
                'IdClase' => $item['idclase'],
                'Nombre' => $item['nombreintervencion'],
                'Codigo' => $item['codigointervencion'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.NicIntervencion::tableName().' ON');
        foreach($items as $item)
        {
            NicIntervencion::updateOrCreate(['IdIntervencion' => $item['IdIntervencion']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.NicIntervencion::tableName().' OFF');
    }
}
