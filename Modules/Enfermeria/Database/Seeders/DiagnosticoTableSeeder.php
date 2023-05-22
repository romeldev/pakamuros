<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\Diagnostico;

class DiagnosticoTableSeeder extends Seeder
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

        $dataNoc = $hojas[3]; // Hoja 4: DX

        $items = $dataNoc->map(function($item) {
            return [
                'IdDiagnostico' => $item['iddiagnostico'],
                'Nombre' => $item['nombre'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.Diagnostico::tableName().' ON');
        foreach($items as $item)
        {
            Diagnostico::updateOrCreate(['IdDiagnostico' => $item['IdDiagnostico']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.Diagnostico::tableName().' OFF');
    }
}
