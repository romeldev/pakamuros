<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\NocClase;

class NocClaseTableSeeder extends Seeder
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

        $items = $dataNoc->whereNotNull('nombreclase')->where('nombreclase', '<>', '')->map(function($item) {
            return [
                'IdClase' => $item['idclase'],
                'IdDominio' => $item['iddominio'],
                'Nombre' => $item['nombreclase'],
                'Codigo' => $item['codigoclase'],
                'Descripcion' => $item['descripcionclase'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.NocClase::tableName().' ON');
        foreach($items as $item)
        {
            NocClase::updateOrCreate(['IdClase' => $item['IdClase']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.NocClase::tableName().' OFF');
    }
}
