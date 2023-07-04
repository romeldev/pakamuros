<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Especialidad;
use Maatwebsite\Excel\Facades\Excel;


class EspecialidadTableSeeder extends Seeder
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
        $data = $hojas[20];


        $items = $data->map(function($item) {
            return [
                'IdEspecialidad' => str_pad($item['idespecialidad'], 2, '0', STR_PAD_LEFT),
                'Descripcion' => $item['cnombre'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Especialidad::tableName().' ON');
        foreach($items as $item)
        {
            Especialidad::updateOrCreate(['IdEspecialidad' => $item['IdEspecialidad']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Especialidad::tableName().' OFF');
    }
}
