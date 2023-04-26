<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\NandaClase;

class NandaClaseTableSeeder extends Seeder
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

        $items = $dataNoc->whereNotNull('nombreclase')->where('nombreclase', '<>', '')->map(function($item) {
            return [
                'IdClase' => $item['idclase'],
                'IdDominio' => $item['iddominio'],
                'Nombre' => $item['nombreclase'],
                'Descripcion' => $item['descripcionclase'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.NandaClase::tableName().' ON');
        foreach($items as $item)
        {
            NandaClase::updateOrCreate(['IdClase' => $item['IdClase']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.NandaClase::tableName().' OFF');
    }
}
