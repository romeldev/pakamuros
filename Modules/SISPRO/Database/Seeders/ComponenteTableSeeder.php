<?php

namespace Modules\SISPRO\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\SISPRO\Models\Maestra\Componente;
use Maatwebsite\Excel\Facades\Excel;


class ComponenteTableSeeder extends Seeder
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
        $data = $hojas[1];

        $items = $data->map(function($item) {
            return [
                'IdComponente' => $item['idcomponente'],
                'Descripcion' => $item['descripcion'],
            ];
        })->values()->toArray();

        // dd($items);

        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Componente::tableName().' ON');
        foreach($items as $item)
        {
            Componente::updateOrCreate(['IdComponente' => $item['IdComponente']], $item);
        }
        DB::connection('sispro')->unprepared('SET IDENTITY_INSERT '.Componente::tableName().' OFF');
    }
}
