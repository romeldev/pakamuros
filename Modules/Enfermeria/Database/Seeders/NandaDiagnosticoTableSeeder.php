<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\NandaDiagnostico;

class NandaDiagnosticoTableSeeder extends Seeder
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

        $dataNoc = $hojas[0]; // Hoja 1: NANDA

        $items = $dataNoc->whereNotNull('nombrediagnostico')->where('nombrediagnostico', '<>', '')->map(function($item) {
            return [
                'IdDiagnostico' => $item['iddiagnostico'],
                'IdClase' => $item['idclase'],
                'Codigo' => $item['codigodiagnostico'],
                'Nombre' => $item['nombrediagnostico'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.NandaDiagnostico::tableName().' ON');
        foreach($items as $item)
        {
            NandaDiagnostico::updateOrCreate(['IdDiagnostico' => $item['IdDiagnostico']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.NandaDiagnostico::tableName().' OFF');
    }
}
