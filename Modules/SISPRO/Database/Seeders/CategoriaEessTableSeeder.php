<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\CategoriaEess;
use Maatwebsite\Excel\Facades\Excel;


class CategoriaEessTableSeeder extends Seeder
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
        $data = $hojas[24];

        $items = $data->map(function($item) {
            return [
                'IdCategoriaEess' => $item['categoriaeess'],
                'Descripcion' => $item['descripcion'],
                'Nivel' => $item['niveleess'],
                'Abreviatura' => $item['abreviatura'],
            ];
        })->values()->toArray();

        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.CategoriaEess::tableName().' ON');
        foreach($items as $item)
        {
            CategoriaEess::updateOrCreate(['IdCategoriaEess' => $item['IdCategoriaEess']], $item);
        }
        // DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.CategoriaEess::tableName().' OFF');
    }
}
