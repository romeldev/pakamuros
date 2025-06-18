<?php

namespace Modules\Farmacia\helpers;

use App\Core\DBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Models\Almacen;
use Modules\Farmacia\Models\FarmMovimientoDetalle;
use Modules\Farmacia\Models\HFarmaciaConfig;
use Modules\Farmacia\Models\IciDiarioLote;
use Modules\Farmacia\Models\MovDetalladoView;

class ICIDiarioDBFGenerator
{

    public static function test()
    {
        $almacen = Almacen::query()
            ->whereHas('hConfig', function ($query) {
                $query->where('tipo', 'int')
                    ->whereIn('clave', ['FARMACIA_ICI', 'ALMACEN_IDI', 'FARMACIA_ICI_DONACION']);
            })
            ->where('idAlmacen', 8)
            ->first();

        $periodoCalculo = Carbon::parse("2025-05-06")->format('Y-m-d');
        $paths = [];

        // $paths[] = self::confi();
        // $paths[] = self::mConfixx($almacen);
        // $paths[] = self::xDemInP($almacen, $periodoCalculo);
        $paths[] = self::xDetIci($almacen, $periodoCalculo);
        dd($paths);
    }

    // public static function generate($periodoCalculo, $fechaReporte)
    // {
    //     $calculoDesde = Carbon::parse($periodoCalculo)->startOfMonth();
    //     $calculoHasta = Carbon::parse($periodoCalculo)->endOfMonth();
    //     $fechaReporte = Carbon::parse($fechaReporte);

    //     $codigoEstab = param('DATOS_GENERALES.CODIGO');
    //     $codigoEstab = fill($codigoEstab, '0', 5);

    //     $filename = "catprec".$fechaReporte->format('Ymd').".DBF";
    //     $zipname = "Catprec_".$calculoDesde->format('Ym')."_".$codigoEstab."_".$fechaReporte->format('Ymd').".zip";


    //     // crear app/tmp si no existe
    //     if(!file_exists(storage_path('app/tmp'))) mkdir(storage_path('app/tmp'), 0777, true);

    //     $filepath = storage_path('app/tmp/'.$filename);
    //     $zippath = storage_path('app/tmp/'.$zipname);



    //     $data = DB::connection('sigh')->select(
    //         "exec usp_Select_Reportecatprec_20221006 ?, ?",
    //         [ $calculoDesde->format('d/m/Y'), $calculoHasta->format('d/m/Y') ]
    //     );

    //     $struct = [
    //         ['CDISA', 'C', 3],
    //         ['CPERIODO', 'C', 6],
    //         ['CCODUE', 'C', 10],
    //         ['MEDCOD', 'C', 8],
    //         ['DESCR', 'C', 250],
    //         ['MEDTIP', 'C', 1],
    //         ['PREADJ', 'N', 12, 6],
    //         ['PREDIST', 'N', 12, 6],
    //         ['PREOPE', 'N', 12, 6],
    //         ['FECHAMOD', 'D', 8],
    //         ['REG_SANIT', 'C', 20],
    //     ];

    //     $dbase = new DBase($filepath);
    //     $dbase->create($struct);

    //     foreach($data as $item)
    //     {
    //         $fechaMod = Carbon::createFromFormat('d/m/Y', $item->FECHAMOD)->format('Ymd');
    //         $dbase->addRecord([
    //             'CDISA' => $item->CDISA,
    //             'CPERIODO' => $item->CPERIODO,
    //             'CCODUE' => $item->CCODUE,
    //             'MEDCOD' => $item->MEDCOD,
    //             'DESCR' => $item->DESCR,
    //             'MEDTIP' => $item->MEDTIP,
    //             'PREADJ' => number_format($item->PREADJ, 6, '.', ''),
    //             'PREDIST' => number_format($item->PREDIST, 6, '.', ''),
    //             'PREOPE' => number_format($item->PREOPE, 6, '.', ''),
    //             'FECHAMOD' => $fechaMod,
    //             'REG_SANIT' => $item->REG_SANIT,
    //         ]);
    //     }

    //     $dbase->close();

    //     // Generar ZIP
    //     $zip = new \ZipArchive;
    //     if ($zip->open($zippath, \ZipArchive::CREATE) === TRUE) {
    //         $zip->addFile($filepath, basename($filepath));
    //         $zip->close();
    //     }else {
    //         throw new \Exception('Error al crear zip');
    //     }

    //     // Eliminar archivo DBF
    //     if(file_exists($filepath)) unlink($filepath);

    //     // dd([
    //     //     'calculoDesde' => $calculoDesde->format('Y-m-d'),
    //     //     'calculoHasta' => $calculoHasta->format('Y-m-d'),
    //     //     'fechaReporte' => $fechaReporte->format('Y-m-d'),
    //     //     'filename' => $filename,
    //     //     'zipname' => $zipname,
    //     //     'filepath' => $filepath,
    //     //     'zippath' => $zippath,
    //     // ]);

    //     return $zippath;
    // }

    public static function generate($periodoCalculo, $fechaReporte)
    {
        // crear app/tmp si no existe
        if (!file_exists(storage_path('app/tmp'))) mkdir(storage_path('app/tmp'), 0777, true);

        $calculoDesde = Carbon::parse($periodoCalculo)->startOfMonth();
        $calculoHasta = Carbon::parse($periodoCalculo)->endOfMonth();
        $fechaReporte = Carbon::parse($fechaReporte);

        $codigoEstab = param('DATOS_GENERALES.CODIGO');
        $codigoEstab = fill($codigoEstab, '0', 5);

        $filename = "catprec" . $fechaReporte->format('Ymd') . ".DBF";
        $zipname = "Catprec_" . $calculoDesde->format('Ym') . "_" . $codigoEstab . "_" . $fechaReporte->format('Ymd') . ".zip";


        // crear app/tmp si no existe
        if (!file_exists(storage_path('app/tmp'))) mkdir(storage_path('app/tmp'), 0777, true);

        $filepath = storage_path('app/tmp/' . $filename);
        $zippath = storage_path('app/tmp/' . $zipname);



        $data = DB::connection('sigh')->select(
            "exec usp_Select_Reportecatprec_20221006 ?, ?",
            [$calculoDesde->format('d/m/Y'), $calculoHasta->format('d/m/Y')]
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

        foreach ($data as $item) {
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
        } else {
            throw new \Exception('Error al crear zip');
        }

        // Eliminar archivo DBF
        if (file_exists($filepath)) unlink($filepath);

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

    public static function confi()
    {
        $codigoEstab = param('DATOS_GENERALES.CODIGO');
        $codigoEstab = fill($codigoEstab, '0', 5);
        $codigoEje = HFarmaciaConfig::where('clave', 'CODIGO_DISA')->where('tipo', 'text')->value('valorTexto');
        $nombrePunt = '';
        $nombreDisa = '';
        $nombreEje = param('DATOS_GENERALES.NOMBRE');
        $tipoPto = 'E';
        $fecha = Carbon::now()->format('d/m/Y');
        $hora = Carbon::now()->format('H:i:s');
        $tipoEnvio = '';
        $clavePto = '';
        $version = 'V2.5.3 19032025';
        $annoMes = '';
        $fechaVer = '19/03/2025';
        $correo = param('DIGEMID.EMAIL');

        $filepath = storage_path('app/tmp/Confi.DBF');

        $struct = [
            ['codigo_pto', 'C', 11],
            ['codigo_dis', 'C', 3],
            ['codigo_eje', 'C', 3],
            ['nombrepunt', 'C', 50],
            ['nombredisa', 'C', 50],
            ['nombreeje', 'C', 50],
            ['tipopto', 'C', 1],
            ['fecha', 'D', 8],
            ['hora', 'C', 8],
            ['tipoenvio', 'C', 1],
            ['clavepto', 'C', 15],
            ['version', 'C', 20],
            ['annomes', 'C', 6],
            ['fechaver', 'C', 20],
            ['correo', 'C', 50],
        ];

        $dbase = new DBase($filepath);
        $dbase->create($struct);

        $dbase->addRecord([
            'codigo_pto' => $codigoEstab,
            'codigo_dis' => '',
            'codigo_eje' => $codigoEje,
            'nombrepunt' => $nombrePunt,
            'nombredisa' => $nombreDisa,
            'nombreeje' => $nombreEje,
            'tipopto' => $tipoPto,
            'fecha' => $fecha,
            'hora' => $hora,
            'tipoenvio' => $tipoEnvio,
            'clavepto' => $clavePto,
            'version' => $version,
            'annomes' => $annoMes,
            'fechaver' => $fechaVer,
            'correo' => $correo,
        ]);

        $dbase->close();

        return $filepath;
    }

    public static function mConfixx(Almacen $almacen)
    {
        $codigoEstab = param('DATOS_GENERALES.CODIGO');
        $codigoEstab = fill($codigoEstab, '0', 5);
        $filepath = storage_path('app/tmp/mConfixx.DBF');

        $struct = [
            ['sis_dp', 'C', 6],
            ['sis_pr', 'C', 1],
            ['sis_mo', 'C', 3],
            ['sis_dd', 'C', 8],
            ['sis_05', 'C', 1],
            ['sis_ti', 'C', 1],
            ['annomes', 'C', 6],
        ];

        $dbase = new DBase($filepath);
        $dbase->create($struct);


        $dbase->addRecord([
            'sis_dp' => $codigoEstab,
            'sis_pr' => 0,
            'sis_mo' => 'SAL',
            'sis_dd' => $almacen->codigoSISMED,
            'sis_05' => $almacen->idTipoLocales,
            'sis_ti' => 'E',
            'annomes' => Carbon::now()->format('Ym'),
        ]);

        $dbase->close();

        return $filepath;
    }

    public static function xDemInP(Almacen $almacen, $periodoCalculo)
    {
        $filepath = storage_path('app/tmp/xDemInP.DBF');
        $periodoCalculo = Carbon::parse($periodoCalculo);
        $idAlmacen = $almacen->idAlmacen;

        $records = CatalogoBienInsumo::query()
            ->whereHas('movDetail', function ($query) use ($idAlmacen) {
                $query->whereHas('Movimiento', function ($query) use ($idAlmacen) {
                    $query->where(function ($query) use ($idAlmacen) {
                        $query->where('MovTipo', 'S')->where('idAlmacenOrigen', $idAlmacen);
                    })->orWhere(function ($query) use ($idAlmacen) {
                        $query->where('MovTipo', 'E')->where('idAlmacenDestino', $idAlmacen);
                    });
                });
            })
            ->get();

        $struct = [
            ['almcod', 'C', 12], //NULL
            ['periodo', 'C', 6],
            ['medcod', 'C', 7], //NULL
            ['mednom', 'C', 100], //NULL
            ['medcnc', 'C', 60], //NULL
            ['medff', 'C', 6], //NULL
            ['medpres', 'C', 78], //NULL
            ['pvtcantid_', 'N', 10, 0],
            ['vtacantid_', 'N', 10, 0],
            ['diferencia', 'N', 11, 0],
        ];

        $dbase = new DBase($filepath);
        $dbase->create($struct);

        foreach ($records as $key => $row) {
            $dbase->addRecord([
                'almcod' => $almacen->codigoSISMED,
                'periodo' => $periodoCalculo->format('Ym'),
                'medcod' => $row->Codigo,
                'mednom' => $row->Nombre,
                'medcnc' => trim($row->Concentracion),
                'medff' => trim($row->FormaFarmaceutica),
                'medpres' => trim($row->Presentacion),
                'pvtcantid_' => 0,
                'vtacantid_' => 0,
                'diferencia' => 0,
            ]);
        }

        $dbase->close();

        return $filepath;
    }

    public static function xDemInV(Almacen $almacen, $periodoCalculo)
    {
        $filepath = storage_path('app/tmp/xDemInV.DBF');
        $periodoCalculo = Carbon::parse($periodoCalculo);
        $idAlmacen = $almacen->idAlmacen;

        $records = MovDetalladoView::query()
            ->with([
                'Paciente',
                'Insumo',
                'TipoDocumento',
            ])
            ->where(function ($query) use ($idAlmacen) {
                $query->where(function ($query) use ($idAlmacen) {
                    $query->where('MovTipo', 'S')->where('IdAlmacenOrigen', $idAlmacen);
                })->orWhere(function ($query) use ($idAlmacen) {
                    $query->where('MovTipo', 'E')->where('IdAlmacenDestino', $idAlmacen);
                });
            })
            ->where('MovTipo', 'S')
            ->whereDate('FechaCreacion', '=', $periodoCalculo->format('Y-m-d'))
            ->get();
        // dd($records->toArray(), $periodoCalculo);

        $struct = [
            ['almcod', 'C', 12], //NULL
            ['pvtnumero', 'C', 9],
            ['pvtfechreg', 'D', 8],
            ['clicod', 'C', 8],
            ['documento', 'C', 10], //NULL
            ['numrcta', 'C', 25], //NULL
            ['tipo_consu', 'C', 30], //NULL
            ['diagnostic', 'C', 5], //NULL
            ['diagnosti2', 'C', 5], //NULL
            ['clides', 'C', 40],
            ['medcod', 'C', 7], //NULL
            ['pvtcantid_', 'N', 8, 0], //NULL
            ['mednom', 'C', 100], //NULL
            ['medcnc', 'C', 60], //NULL
            ['medff', 'C', 6], //NULL
            ['medpres', 'C', 78], //NULL
            ['vtatipodoc', 'C', 2], //NULL
            ['vtaformpag', 'C', 2], //NULL
            ['fpgabrev', 'C', 4], //NULL
            ['vtacantid_', 'N', 8, 0], //NULL
            ['faltante', 'N', 9, 0], //NULL
        ];

        $dbase = new DBase($filepath);
        $dbase->create($struct);

        foreach ($records as $key => $row) {
            $dbase->addRecord([
                'almcod' => $almacen->codigoSISMED,
                'pvtnumero' => '',
                'pvtfechreg' => $periodoCalculo->format('Ymd'),
                'clicod' => $row->Paciente->IdPaciente,
                'documento' => $row->Paciente->NroDocumento ?? $row->DocIdentidadExt,
                'numrcta' => $row->IdCuentaAtencion,
                'tipo_consu' => $row->TipoConcepto,
                'diagnostic' => $row->CodigoCIE10,
                'diagnosti2' => NULL,
                'clides' => $row->Paciente->IdPaciente ? $row->Paciente->ApellidosNombres : $row->PacienteExt,
                'medcod' => $row->Insumo->Codigo,
                'pvtcantid_' => 0,
                'mednom' => $row->Insumo->Nombre,
                'medcnc' => trim($row->Insumo->Concentracion),
                'medff' => trim($row->Insumo->FormaFarmaceutica),
                'medpres' => trim($row->Insumo->Presentacion),
                'vtatipodoc' => $row->IdTipoConcepto,
                'vtaformpag' => '',
                'fpgabrev' => '',
                'vtacantid_' => 0,
                'faltante' => 0,
            ]);
        }

        $dbase->close();

        return $filepath;
    }

    public static function xDetIci(Almacen $almacen, $periodoCalculo)
    {
        $filepath = storage_path('app/tmp/xDetIci.DBF');
        $periodoCalculo = Carbon::parse($periodoCalculo);
        $idAlmacen = $almacen->idAlmacen;

        $records = IciDiarioLote::query()
            ->with(['Item'])
            ->whereRaw("EXISTS (
                SELECT 1
                FROM SIGH.dbo.farmAlmacen
                WHERE HGJ_ICI_DIARIO_LOTE.CodigoPre COLLATE Modern_Spanish_CI_AS =
                    farmAlmacen.codigoSISMED COLLATE Modern_Spanish_CI_AS
                AND farmAlmacen.idAlmacen = ?)", [$idAlmacen])
            ->where('Periodo',  $periodoCalculo->format('Ymd'))
            ->get();

        $records = $records->sortBy('Item.Nombre');
        // dd($records->toArray(), $periodoCalculo);

        $struct = [
            ['nro', 'N', 6, 0],
            ['codigo_eje', 'C', 3],
            ['cod_pre', 'C', 11],
            ['tipsum', 'C', 1],
            ['annomes', 'C', 8],
            ['cod_med', 'C', 10],
            ['nom_med', 'C', 250],
            ['med_ff', 'C', 10],
            ['med_pet', 'C', 10],
            ['medlote', 'C', 15],
            ['medfechvto', 'D', 8],
            ['medregsan', 'C', 15],
            ['tipsum2', 'C', 2],
            ['ffinan', 'C', 3],
            ['med_tip', 'C', 1],
            ['precio_ope', 'N', 10, 2],
            ['stock_inic', 'N', 10, 2],
            ['ingreso', 'N', 10, 2],
            ['ventas', 'N', 10, 2],
            ['int_sanit', 'N', 10, 2],
            ['fact_per', 'N', 10, 2],
            ['def_nac', 'N', 10, 2],
            ['exo', 'N', 10, 2],
            ['soat', 'N', 10, 2],
            ['cre_hosp', 'N', 10, 2],
            ['otr_conv', 'N', 10, 2],
            ['devol', 'N', 10, 2],
            ['sal_conins', 'N', 10, 2],
            ['sis', 'N', 10, 2],
            ['otr_sal', 'N', 10, 2],
            ['cantreceta', 'N', 10, 2],
            ['total_cons', 'N', 10, 2],
            ['stock_fina', 'N', 10, 2],
        ];

        $dbase = new DBase($filepath);
        $dbase->create($struct);

        foreach ($records as $key => $row) {
            // dd($row->FecExp);
            $dbase->addRecord([
                'nro' => $key + 1,
                'codigo_eje' => $row->CodigoEje,
                'cod_pre' => $row->CodigoPre,
                'tipsum' => $row->TipoSum,
                'annomes' => $row->Periodo,
                'cod_med' => $row->CodigoMed,
                'nom_med' => $row->Item->Nombre,
                'med_ff' => trim($row->Item->FormaFarmaceutica),
                'med_pet' => trim($row->Item->Presentacion),
                'medlote' => $row->Lote,
                'medfechvto' => $row->FecExp->format('Ymd'),
                'medregsan' => $row->RegistroSanitario,
                'tipsum2' => NULL,
                'ffinan'    => NULL,
                'med_tip' => substr($row->Item->TipoProductoDescripcion, 0, 1),
                'precio_ope' => $row->PrecioOperacion,
                'stock_inic' => $row->SaldoPrevio,
                'ingreso' => $row->Ingreso,
                'ventas' => $row->Venta,
                'int_sanit' => $row->InterSanitaria,
                'fact_per' => $row->FacPerdida,
                'def_nac' => $row->DefNacional,
                'exo' => $row->Exoneraciones,
                'soat' => $row->Soat,
                'cre_hosp' => $row->CredHosp,
                'otr_conv' => $row->OtroConvenio,
                'devol' => $row->DevStock,
                'sal_conins' => $row->Saldo,
                'sis' => $row->Sis,
                'otr_sal' => $row->OtrasSalidas,
                'cantreceta' => $row->Requerimiento,
                'total_cons' => $row->TotalSalidas,
                'stock_fina' => $row->StockFin,
            ]);
        }

        $dbase->close();

        return $filepath;
    }
}
