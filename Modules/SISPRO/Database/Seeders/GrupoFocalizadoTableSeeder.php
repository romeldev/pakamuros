<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\GrupoFocalizado;
use Maatwebsite\Excel\Facades\Excel;


class GrupoFocalizadoTableSeeder extends Seeder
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
        $data = $hojas[13];


        $items = $data->map(function($item) {
            return [
                'IdGrupoFocalizado' => $item['idgrupofocalizado'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.GrupoFocalizado::tableName().' ON');
        foreach($items as $item)
        {
            GrupoFocalizado::updateOrCreate(['IdGrupoFocalizado' => $item['IdGrupoFocalizado']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.GrupoFocalizado::tableName().' OFF');
    }
}
