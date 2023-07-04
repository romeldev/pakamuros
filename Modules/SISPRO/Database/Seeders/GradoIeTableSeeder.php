<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\GradoIe;
use Maatwebsite\Excel\Facades\Excel;


class GradoIeTableSeeder extends Seeder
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
        $data = $hojas[29];


        $items = $data->map(function($item) {
            return [
                'IdGrado' => $item['idgrado'],
                'Descripcion' => $item['descripcion'],
                'IdNivel' => $item['idnivel'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.GradoIe::tableName().' ON');
        foreach($items as $item)
        {
            GradoIe::updateOrCreate(['IdGrado' => $item['IdGrado']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.GradoIe::tableName().' OFF');
    }
}
