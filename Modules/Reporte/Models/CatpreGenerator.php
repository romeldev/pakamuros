<?php

namespace Modules\Reporte\Models;

use App\Core\DBase;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CatpreGenerator
{

    public static function generate($periodoCalculo, $fechaReporte)
    {
        $calculoDesde = Carbon::parse($periodoCalculo)->startOfMonth();
        $calculoHasta = Carbon::parse($periodoCalculo)->endOfMonth();
        $fechaReporte = Carbon::parse($fechaReporte);

        $codigoEstab = param('DATOS_GENERALES.CODIGO');
        $codigoEstab = fill($codigoEstab, '0', 5);

        $filename = "catprec".$fechaReporte->format('Ymd').".DBF";
        $zipname = "Catprec_".$calculoDesde->format('Ym')."_".$codigoEstab."_".$fechaReporte->format('Ymd').".zip";


        // crear app/tmp si no existe
        if(!file_exists(storage_path('app/tmp'))) mkdir(storage_path('app/tmp'), 0777, true);

        $filepath = storage_path('app/tmp/'.$filename);
        $zippath = storage_path('app/tmp/'.$zipname);



        $data = DB::connection('sigh')->select(
            "exec usp_Select_Reportecatprec_20221006 ?, ?",
            [ $calculoDesde->format('d/m/Y'), $calculoHasta->format('d/m/Y') ]
        );

        $struct = [
            ['CDISA', 'C', 3],
            ['CPERIODO', 'C', 6],
            ['CCODUE', 'C', 10],
            ['MEDCOD', 'C', 8],
            ['DESCR', 'C', 250],
            ['MEDTIP', 'C', 1],
            ['PREADJ', 'N', 12, 6],
            ['PREDIST', 'N', 12, 6],
            ['PREOPE', 'N', 12, 6],
            ['FECHAMOD', 'D', 8],
            ['REG_SANIT', 'C', 20],
        ];

        $dbase = new DBase($filepath);
        $dbase->create($struct);

        foreach($data as $item)
        {
            $fechaMod = Carbon::createFromFormat('d/m/Y', $item->FECHAMOD)->format('Ymd');
            $dbase->addRecord([
                'CDISA' => $item->CDISA,
                'CPERIODO' => $item->CPERIODO,
                'CCODUE' => $item->CCODUE,
                'MEDCOD' => $item->MEDCOD,
                'DESCR' => $item->DESCR,
                'MEDTIP' => $item->MEDTIP,
                'PREADJ' => number_format($item->PREADJ, 6, '.', ''),
                'PREDIST' => number_format($item->PREDIST, 6, '.', ''),
                'PREOPE' => number_format($item->PREOPE, 6, '.', ''),
                'FECHAMOD' => $fechaMod,
                'REG_SANIT' => $item->REG_SANIT,
            ]);
        }
       
        $dbase->close();

        // Generar ZIP
        $zip = new \ZipArchive;
        if ($zip->open($zippath, \ZipArchive::CREATE) === TRUE) {
            $zip->addFile($filepath, basename($filepath));
            $zip->close();
        }else {
            throw new \Exception('Error al crear zip');
        }

        // Eliminar archivo DBF
        if(file_exists($filepath)) unlink($filepath);

        // dd([
        //     'calculoDesde' => $calculoDesde->format('Y-m-d'),
        //     'calculoHasta' => $calculoHasta->format('Y-m-d'),
        //     'fechaReporte' => $fechaReporte->format('Y-m-d'),
        //     'filename' => $filename,
        //     'zipname' => $zipname,
        //     'filepath' => $filepath,
        //     'zippath' => $zippath,
        // ]);

        return $zippath;
    }
}

