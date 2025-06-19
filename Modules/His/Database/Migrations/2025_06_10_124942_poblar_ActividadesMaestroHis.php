<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PoblarActividadesMaestroHis extends Migration
{

    public function up()
    {
        
        $filePath = base_path('Modules/His/Database/Seeders/data/MAESTRO_HIS_CIE_CPMS.xlsx');

        if (!file_exists($filePath)) {
            throw new \Exception("El archivo Excel no existe en la ruta: {$filePath}");
        }

        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $block = 400; // 400 * 5(filas) = 2000 => no exeder los 2100 parameters
        $data = [];

        foreach ($rows as $key => $row) {
            if ($key === 0) continue; // Omitir encabezados

            // Salta filas vacías
            if (empty(array_filter($row))) continue;

            $data[] = [
                'Codigo' => trim($row[0]),
                'Descripcion' => trim($row[1]),
                'Tipo' => trim($row[2]),
                'TipoDescripcion' => trim($row[3]),
                'Estado' => trim($row[4]),
            ];

            if (count($data) === $block) {
                DB::table('ActividadesHis')->insert($data);
                $data = [];
            }
        }

        // Insertar lo que queda
        if (!empty($data)) {
            DB::table('ActividadesHis')->insert($data);
        }
    }

    public function down()
    {
        DB::table('ActividadesHis')->delete();
    }
}
