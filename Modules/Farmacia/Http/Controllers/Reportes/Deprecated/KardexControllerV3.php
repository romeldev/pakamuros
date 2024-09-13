<?php

namespace Modules\Farmacia\Http\Controllers\Reportes\Deprecated;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\KardexResource;

class KardexControllerV3 extends Controller
{
    public function index(Request $request)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $filtros = $request->all();
        $query = $this->getData($filtros);
        // $query->where('FM.MovTipo', 'E');
        $data = $query->get();
        $prevFilter = $filtros;
        $prevFilter['fechaFin'] = Carbon::parse($filtros['fechaInicio'])->subDay()->format('Y-m-d');
        unset($prevFilter['fechaInicio']);
        $prevQuery = $this->getDataSaldoPrev($prevFilter);
        $saldoInp = $prevQuery->where('FM.MovTipo', 'E')->where('FM.idAlmacenDestino', $prevFilter['almacenId'])->sum('Cantidad');
        $prevQuery = $this->getDataSaldoPrev($prevFilter);
        $saldoOut = $prevQuery->where('FM.MovTipo', 'S')->where('FM.idAlmacenOrigen', $prevFilter['almacenId'])->sum('Cantidad');
        $saldoIni =  $saldoInp - $saldoOut;
        $items = KardexResource::collection($data)->resolve();
        //
        $ingresos = 0;
        $salidas = 0;
        foreach ($items as &$item) {
            if ($item['MovTipo'] === 'E') {
                $saldoIni += $item['Cantidad'];
                $ingresos += $item['Cantidad'];
                $item['Ingreso'] = $item['Cantidad'];
                $item['Saldo'] = $saldoIni;
            } else {
                $saldoIni -= $item['Cantidad'];
                $salidas += $item['Cantidad'];
                $item['Salida'] = $item['Cantidad'];
                $item['Saldo'] = $saldoIni;
            }
        }
        $resources = [
            'records' => $items,
            'ingresos' => $ingresos,
            'salidas' => $salidas,
            'saldoIni' => $saldoInp - $saldoOut,
        ];

        return response()->json($resources);
    }

    public function export(Request $request, $formato)
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', 0);
        $filtros = $request->all();
        $query = $this->getData($filtros);
        $data = $query->get();
        //get previos
        $prevFilter = $filtros;
        $prevFilter['fechaFin'] = Carbon::parse($filtros['fechaInicio'])->subDay()->format('Y-m-d');
        unset($prevFilter['fechaInicio']);
        $prevData = $this->getDataSaldoPrev($prevFilter);
        $saldoInp = $prevData->where('FM.MovTipo', 'E')->where('FM.idAlmacenDestino', $prevFilter['almacenId'])->sum('Cantidad');
        $prevData = $this->getDataSaldoPrev($prevFilter);
        $saldoOut = $prevData->where('FM.MovTipo', 'S')->where('FM.idAlmacenOrigen', $prevFilter['almacenId'])->sum('Cantidad');
        $saldoIni =  $saldoInp - $saldoOut;
        if ($formato === 'pdf') {
            $mpdf = new MPDFClass(['margin_top' => 22, 'format' => 'Legal', 'orientation' => 'L']);
            $resources['records'] = KardexResource::collection($data)->resolve();
            $mpdf->loadHeaderView('farmacia::layouts.oficio.header');
            $mpdf->loadView('farmacia::reports.kardex.kardexPdf', compact('resources', 'filtros', 'saldoIni'));
            return $mpdf->stream('Kardex de farmacia' . Carbon::now() . '.pdf');
        } else {
            $resources['records'] = KardexResource::collection($data)->resolve();
            $resources['filtros'] = $filtros;
            $resources['saldoIni'] = $saldoIni;
            return (new CommonExport())->resources($resources, 'farmacia::reports.kardex.kardexExcel')->download('Kardex de farmacia' . Carbon::now() . '.xlsx');
        }
    }

    private function getData($request): \Illuminate\Database\Query\Builder
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $query = DB::connection('sqlsrv_sigh')->table('farmMovimientoDetalle')
            ->selectRaw("
              farmMovimientoDetalle.*
              ,TC.Concepto as tipoConcepto,
              FO.descripcion AS origen,
              FD.descripcion AS destino,
              INS.Codigo , INS.Nombre as insumo,
              FM.idEstadoMovimiento, FM.DocumentoNumero AS nroDoc,
              fm.idAlmacenOrigen, FM.idAlmacenDestino,
              CASE WHEN PV.ApellidoPaterno IS NOT NULL THEN
                        CONCAT(PV.ApellidoPaterno, ' ',PV.ApellidoMaterno, ' ',PV.PrimerNombre, ' ', PV.SegundoNombre)
                   WHEN PNI.ApellidoPaterno IS NOT NULL THEN
                        CONCAT(PNI.ApellidoPaterno, ' ',PNI.ApellidoMaterno, ' ',PNI.PrimerNombre, ' ', PNI.SegundoNombre)
                   WHEN PMP.ApellidoPaterno IS NOT NULL THEN
                        CONCAT(PMP.ApellidoPaterno, ' ',PMP.ApellidoMaterno, ' ',PMP.PrimerNombre, ' ', PMP.SegundoNombre)
              END AS paciente,
              CASE WHEN [FMNI].idTipoCompra IS NOT NULL THEN
                        TCNI.descripcion
                   WHEN [FMV].tipoVenta IS NOT NULL THEN
                        [FMV].tipoVenta
              END AS tipoOperacion,
              CASE WHEN [FMNI].idCuentaAtencion IS NOT NULL THEN
                        [FMNI].idCuentaAtencion
                   WHEN [FMV].idCuentaAtencion IS NOT NULL THEN
                        [FMV].idCuentaAtencion
              END AS idCuentaAtencion,
              CASE WHEN [FMNI].idCuentaAtencion IS NOT NULL THEN
                        [FMNISER].Nombre
                   WHEN [FMV].idCuentaAtencion IS NOT NULL THEN
                        [FMVSER].Nombre
              END AS servicioIngreso,
              CASE WHEN [FMVMED].IdEmpleado IS NOT NULL THEN
                        CONCAT(FMVMEDEMP.ApellidoPaterno, ' ',FMVMEDEMP.ApellidoMaterno, ' ',FMVMEDEMP.Nombres)
              END AS prescriptor,
              FM.fechaCreacion
            ")
            ->leftJoin('FactCatalogoBienesInsumos as INS', 'farmMovimientoDetalle.idProducto', '=', 'INS.IdProducto')
            ->join('farmMovimiento AS FM', function ($join) {
                $join->on('farmMovimientoDetalle.MovNumero', '=', 'FM.MovNumero');
                $join->on('farmMovimientoDetalle.MovTipo', '=', 'FM.MovTipo');
            })
            ->leftJoin('farmTipoConceptos as TC', 'FM.idTipoConcepto', '=', 'TC.idTipoConcepto')
            ->leftJoin('farmAlmacen as FO', 'FM.idAlmacenOrigen', '=', 'FO.idAlmacen')
            ->leftJoin('farmAlmacen as FD', 'FM.idAlmacenDestino', '=', 'FD.idAlmacen')
            ->leftJoin('farmMovimientoVentas AS FMV', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMV.movNumero');
                $join->on('FM.MovTipo', '=', 'FMV.movTipo');
            })
            ->leftJoin('Atenciones as FMVAT', 'FMV.idCuentaAtencion', '=', 'FMVAT.IdCuentaAtencion')
            ->leftJoin('Servicios as FMVSER', 'FMVAT.IdServicioIngreso', '=', 'FMVSER.IdServicio')
            ->leftJoin('Medicos as FMVMED', 'FMV.idPrescriptor', '=', 'FMVMED.IdMedico')
            ->leftJoin('Empleados as FMVMEDEMP', 'FMVMED.IdEmpleado', '=', 'FMVMEDEMP.IdEmpleado')
            ->leftJoin('Pacientes AS PV', 'FMV.idPaciente', '=', 'PV.IdPaciente')
            ->leftJoin('farmMovimientoNotaIngreso AS FMNI', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMNI.MovNumero');
                $join->on('FM.MovTipo', '=', 'FMNI.MovTipo');
            })
            ->leftJoin('Atenciones as FMNIAT', 'FMNI.idCuentaAtencion', '=', 'FMNIAT.IdCuentaAtencion')
            ->leftJoin('Servicios as FMNISER', 'FMNIAT.IdServicioIngreso', '=', 'FMNISER.IdServicio')
            ->leftJoin('Pacientes AS PNI', 'FMNI.idPaciente', '=', 'PNI.IdPaciente')
            ->leftJoin('farmTipoCompra AS TCNI', 'FMNI.idTipoCompra', '=', 'TCNI.idTipoCompra')
            //INTERVENCIONES SANITARIAS | PROGRAMAS
            ->leftJoin('farmMovimientoProgramas AS FMP', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMP.MovNumero');
                $join->on('FM.MovTipo', '=', 'FMP.MovTipo');
            })
            ->leftJoin('Pacientes AS PMP', 'FMP.idPaciente', '=', 'PMP.IdPaciente')
            ->where('FM.idEstadoMovimiento', 1)
            ->orderBy('FM.fechaCreacion', 'ASC')
            ->orderBy('FM.MovNumero', 'DESC')
            ->orderBy('farmMovimientoDetalle.Item');

        isset($request['IdTipoSalida']) && $query->where('farmMovimientoDetalle.IdTipoSalidaBienInsumo',  $request['IdTipoSalida']);
        isset($request['fechaInicio']) && $query->whereDate('FM.fechaCreacion', '>=', $request['fechaInicio']);
        isset($request['fechaFin']) && $query->whereDate('FM.fechaCreacion', '<=', $request['fechaFin']);
        isset($request['atencionIds']) && $query->where(function ($q) use ($atencionNros) {
            $q->whereIn('FMV.idCuentaAtencion', $atencionNros);
            $q->whereIn('FMNI.idCuentaAtencion', $atencionNros, 'or');
        });
        isset($request['codigo']) && $query->where('INS.Codigo', $request['codigo']);
        isset($request['lote']) && $query->where('farmMovimientoDetalle.Lote', $request['lote']);
        isset($request['DocumentoNumero']) && $query->where('FM.DocumentoNumero', '=', $request['DocumentoNumero']);
        isset($request['almacenId']) &&  $query->where(function ($q) use ($request) {
            $q->where(function ($q) use ($request) {
                $q->where('FM.idAlmacenDestino', $request['almacenId']);
                $q->where('FM.MovTipo', 'E');
            });
            $q->orWhere(function ($q) use ($request) {
                $q->where('FM.idAlmacenOrigen', $request['almacenId']);
                $q->where('FM.MovTipo', 'S');
            });
        });

        return $query;
    }

    private function getDataSaldoPrev($request): \Illuminate\Database\Query\Builder
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $query = DB::connection('sqlsrv_sigh')->table('farmMovimientoDetalle')
            ->selectRaw("farmMovimientoDetalle.Cantidad, farmMovimientoDetalle.MovTipo")
            ->leftJoin('FactCatalogoBienesInsumos as INS', 'farmMovimientoDetalle.idProducto', '=', 'INS.IdProducto')
            ->leftJoin('farmMovimiento AS FM', function ($join) {
                $join->on('farmMovimientoDetalle.MovNumero', '=', 'FM.MovNumero');
                $join->on('farmMovimientoDetalle.MovTipo', '=', 'FM.MovTipo');
            })
            ->where('FM.idEstadoMovimiento', 1);

        isset($request['IdTipoSalida']) && $query->where('farmMovimientoDetalle.IdTipoSalidaBienInsumo',  $request['IdTipoSalida']);
        isset($request['fechaInicio']) && $query->whereDate('FM.fechaCreacion', '>=', $request['fechaInicio']);
        isset($request['fechaFin']) && $query->whereDate('FM.fechaCreacion', '<=', $request['fechaFin']);
        isset($request['atencionIds']) && $query->where(function ($q) use ($atencionNros) {
            $q->whereIn('FMV.idCuentaAtencion', $atencionNros);
            $q->whereIn('FMNI.idCuentaAtencion', $atencionNros, 'or');
        });
        isset($request['codigo']) && $query->where('INS.Codigo', $request['codigo']);
        isset($request['lote']) && $query->where('farmMovimientoDetalle.Lote', $request['lote']);
        isset($request['DocumentoNumero']) && $query->where('FM.DocumentoNumero', '=', $request['DocumentoNumero']);

        return $query;
    }
}
