<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\NocResultado;

class NocResultadoTableSeeder extends Seeder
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

        $dataNoc = $hojas[1]; // Hoja 3: NIC

        $items = $dataNoc->map(function($item) {
            return [
                'IdResultado' => $item['idresultado'],
                'IdClase' => $item['idclase'],
                'Nombre' => $item['nombreresultado'],
                'Codigo' => $item['codigoresultado'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.NocResultado::tableName().' ON');
        foreach($items as $item)
        {
            NocResultado::updateOrCreate(['IdResultado' => $item['IdResultado']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.NocResultado::tableName().' OFF');
    }
}
