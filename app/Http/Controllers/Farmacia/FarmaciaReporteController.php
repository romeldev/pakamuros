<?php

namespace App\Http\Controllers\Farmacia;

use App\Exports\IciDiarioExport;
use App\Exports\IciMensualExport;
use App\Http\Controllers\Controller;
use App\Models\Farmacia\IciDiario;
use App\Models\Farmacia\IciMensual;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class FarmaciaReporteController extends Controller
{
    public function reporte_ici_diario(Request $request)
    {
        $fecha = $request->fecha;
        $tiempo = strtotime($fecha);
        $dia = date("d",$tiempo);
        $mes = date("m",$tiempo);
        $anio = date("Y",$tiempo);
        $periodo = $anio.$mes.$dia;
        $detalles = IciDiario::where('PERIODO', $periodo)->get();
        return Excel::download(new IciDiarioExport($detalles, $periodo), "ICIDIARIO-$periodo.xlsx");
//        return view('excel.Farmacia.IciDiario', compact('detalles', 'periodo'));
    }

    public function reporte_ici_mensual(Request $request)
    {
        $fecha = $request->fecha;
        $tiempo = strtotime($fecha);
        $dia = date("d",$tiempo);
        $mes = date("m",$tiempo);
        $anio = date("Y",$tiempo);
        $periodo = $anio.$mes;
        $detalles = IciMensual::where('annomes', $periodo)->get();
        return Excel::download(new IciMensualExport($detalles, $periodo), "ICIMENSUAL-$periodo.xlsx");
    }
}
