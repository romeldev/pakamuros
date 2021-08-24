<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Exports\BienContenedorOxigenoExport;
use App\Exports\ConsumoOxigenoExport;
use App\Exports\IngresoOxigenoExport;
use App\Exports\ProduccionOxigenoExport;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Movimiento;
use App\Models\Oxigeno\MovimientoView;
use App\Models\Oxigeno\Produccion;
use App\Models\Oxigeno\TipoMovimiento;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ReporteOxigenoController extends Controller
{
    public function exportar_excel(Request $request, $tipoReporte)
    {
        $fechaInicio = $request->fecha_inicio;
        $fechaFin = $request->fecha_fin;
        $horaInicio = $request->hora_inicio;
        $horaFin = $request->hora_fin;

        switch ($tipoReporte)
        {
            case 'reporte_produccion': {
                $movimientos = Movimiento::where('id_tipo_movimiento', 4)
                    ->where('fecha', '>=', $fechaInicio)
                    ->where('fecha', '<=', $fechaFin)
                    ->where('estado', 'ACTIVO')
                    ->get();
                $nombre_archivo = "produccion_{$fechaInicio}_{$fechaFin}.xlsx";
                return Excel::download(new ProduccionOxigenoExport($movimientos), $nombre_archivo);
            }break;
            case 'reporte_consumo': {
                $controlMovimientoAdmitido = [11];
                $tiposMovimiento = TipoMovimiento::whereIn('tipo', ['S'])->pluck('id');
                $tiposMovimiento = array_merge($tiposMovimiento->toArray(), $controlMovimientoAdmitido);
                $movimientos = Movimiento::whereIn('id_tipo_movimiento', $tiposMovimiento)
                    ->where('fecha', '>=', $fechaInicio)
                    ->where('fecha', '<=', $fechaFin)
                    ->where('cantidad', '<=', 0)
                    ->where('estado', 'ACTIVO')
                    ->get();
                $nombre_archivo = "consumo_{$fechaInicio}_{$fechaFin}.xlsx";
                return Excel::download(new ConsumoOxigenoExport($movimientos), $nombre_archivo);

            } break;
            case 'reporte_ingreso': {
//                $controlMovimientoAdmitido = [11];
                $tiposMovimiento = TipoMovimiento::where('tipo', 'E')->where('id', '!=', 4)->pluck('id');
//                $tiposMovimiento = array_merge($tiposMovimiento->toArray(), $controlMovimientoAdmitido);
                $movimientos = Movimiento::whereIn('id_tipo_movimiento', $tiposMovimiento)
                    ->where('fecha', '>=', $fechaInicio)
                    ->where('fecha', '<=', $fechaFin)
                    ->where('estado', 'ACTIVO')
                    ->get();
                $nombre_archivo = "ingreso_{$fechaInicio}_{$fechaFin}.xlsx";
                return Excel::download(new IngresoOxigenoExport($movimientos), $nombre_archivo);
            } break;
            case 'bien_contenedor':
            {
                $contenedores = Contenedor::where('estado', 1)->get();
                $fechaInicio = date('d-m-Y');
                $nombre_archivo = "bien_contenedor_{$fechaInicio}.xlsx";
                return Excel::download(new BienContenedorOxigenoExport($contenedores), $nombre_archivo);
            } break;
            case 'grafico_general': {
                $fechaHoraInicio = "$fechaInicio $horaInicio";
                $fechaHoraFin = "$fechaFin $horaFin";
                $fechaHoraInicioUnix = strtotime($fechaHoraInicio);
                $fechaHoraFinUnix = strtotime($fechaHoraFin);
                $movimientos = MovimientoView::whereBetween('fecha_hora_unix', [$fechaHoraInicioUnix, $fechaHoraFinUnix])->get();
                dd($movimientos->toArray());
            } break;
        }
    }
}
