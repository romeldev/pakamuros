<?php

namespace Modules\Rehabilitacion\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Rehabilitacion\Models\Procedimiento;

class ProcedimientoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $hojas = Excel::toCollection(new ReadImport(), base_path('Modules/Rehabilitacion/Database/Seeders/data/TERAPIA_CATALOGO.xlsx'));

        $data = $hojas[1];

        $items = $data->map(function($item) {
            $x = [
                'IdProcedimiento' => $item['idprocedimiento'],
                'Descripcion' => $item['descripcion'],
                'Codigo' => $item['codigo'],
                'IdTerapia' => $item['idterapia'],
            ];
            return $x;
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.Procedimiento::tableName().' ON');
        foreach($items as $item)
        {
            Procedimiento::updateOrCreate(['IdProcedimiento' => $item['IdProcedimiento']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.Procedimiento::tableName().' OFF');
    }
}
