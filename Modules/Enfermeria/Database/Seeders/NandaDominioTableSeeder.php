<?php

namespace Modules\Enfermeria\Database\Seeders;

use App\Imports\ReadImport;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Enfermeria\Models\NandaDominio;

class NandaDominioTableSeeder extends Seeder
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

        $items = $dataNoc->whereNotNull('nombredominio')->where('nombredominio', '<>', '')->map(function($item) {
            return [
                'IdDominio' => $item['iddominio'],
                'Nombre' => $item['nombredominio'],
                'Descripcion' => $item['descripciondominio'],
            ];
        })->values()->toArray();

        DB::unprepared('SET IDENTITY_INSERT '.NandaDominio::tableName().' ON');
        foreach($items as $item)
        {
            NandaDominio::updateOrCreate(['IdDominio' => $item['IdDominio']], $item);
        }
        DB::unprepared('SET IDENTITY_INSERT '.NandaDominio::tableName().' OFF');
    }
}
