<?php

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class PoblarIdtipoactividadDxCatalogoservicios extends Migration
{

    public function up()
    {
        // Ruta del archivo Excel
        $filePath = storage_path('app/his/ACTIVIDADES_HIS.xlsx');

        if (!file_exists($filePath)) {
            throw new \Exception("El archivo Excel no existe en la ruta: {$filePath}");
        }

        // Leer el archivo Excel
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Convertir datos del Excel a un array
        $data = [];
        foreach ($rows as $key => $row) {
            if ($key === 0) continue; // Omitir encabezados
            $data[$row[1]] = [
                'idTipo' => $row[0],
                'codigo' => $row[1],
                
            ];
        }

        Diagnostico::chunk(1000, function ($diagnosticos) use ($data) {
            foreach ($diagnosticos as $dx) {
                if (empty($dx->codigoCIEsinPto)) continue; 
        
                $dato = $data[trim($dx->codigoCIEsinPto)] ?? null;
                if (!$dato) continue; 
        
                $dx->IdTipoActividad = (int)$dato['idTipo'];
                $dx->save(); 
            }
        });

        CatalogoServicio::chunk(1000, function ($catalogo) use ($data) {
            foreach ($catalogo as $cat) {
                if (empty($cat->Codigo)) continue; 
        
                $dato = $data[trim($cat->Codigo)] ?? null;
                if (!$dato) continue; 
        
                $cat->IdTipoActividad = (int)$dato['idTipo'];
                $cat->save(); 
            }
        });
    }


    public function down()
    {
        DB::connection('sigh')->table('Diagnosticos')->update(['IdTipoActividad' => null]);
        DB::connection('sigh')->table('FactCatalogoServicios')->update(['IdTipoActividad' => null]);
    }
}
