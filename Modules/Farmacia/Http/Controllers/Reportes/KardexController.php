<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\KardexResource;
use Modules\Farmacia\Models\MovDetalleWithCab;

class KardexController extends Controller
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
        $saldoIni = $this->getDataSaldoPrev($prevFilter);
        $items = KardexResource::collection($data)->resolve();
        //
        $ingresos = 0;
        $salidas = 0;
        $saldoIniRes = $saldoIni;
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
            'saldoIni' => $saldoIniRes,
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
        // dd($data->toArray());
        //get previos
        $prevFilter = $filtros;
        $prevFilter['fechaFin'] = Carbon::parse($filtros['fechaInicio'])->subDay()->format('Y-m-d');
        unset($prevFilter['fechaInicio']);
        $saldoIni = $this->getDataSaldoPrev($prevFilter);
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

    private function getData($request)
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $query = MovDetalleWithCab::query()
            ->with([
                'Concepto',
                'Documento',
                'DocumentoOrigen',
                'Origen',
                'Destino',
                'Paciente',
                'ServicioIngreso',
                'MedicoPrescriptor.Empleado',
            ])
            ->where('IdEstadoMovimiento', 1)
            ->orderBy('FechaCreacion', 'ASC')
            ->orderBy('MovNumero', 'DESC')
            ->orderBy('Item');

        isset($request['IdTipoSalida']) && $query->where('IdTipoSalidaBienInsumo',  $request['IdTipoSalida']);
        isset($request['fechaInicio']) && $query->whereDate('FechaCreacion', '>=', $request['fechaInicio']);
        isset($request['fechaFin']) && $query->whereDate('FechaCreacion', '<=', $request['fechaFin']);
        isset($request['atencionIds']) && $query->where(function ($q) use ($atencionNros) {
            $q->whereIn('IdCuentaAtencion', $atencionNros);
            $q->whereIn('IdCuentaAtencion', $atencionNros, 'or');
        });
        isset($request['codigo']) && $query->where('Codigo', $request['codigo']);
        isset($request['lote']) && $query->where('Lote', $request['lote']);
        isset($request['DocumentoNumero']) && $query->where('DocumentoNumero', '=', $request['DocumentoNumero']);
        isset($request['almacenId']) &&  $query->where(function ($q) use ($request) {
            $q->where(function ($q) use ($request) {
                $q->where('IdAlmacenDestino', $request['almacenId']);
                $q->where('MovTipo', 'E');
            });
            $q->orWhere(function ($q) use ($request) {
                $q->where('IdAlmacenOrigen', $request['almacenId']);
                $q->where('MovTipo', 'S');
            });
        });

        return $query;
    }

    private function getDataSaldoPrev($request) : int
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $query = DB::connection('sqlsrv_sigh')->table('farmMovimientoDetalle')
            ->selectRaw("COALESCE(SUM(case farmMovimientoDetalle.MovTipo when 'E' then farmMovimientoDetalle.Cantidad else farmMovimientoDetalle.Cantidad*-1 end), 0) as Cantidad")
            ->leftJoin('FactCatalogoBienesInsumos as INS', 'farmMovimientoDetalle.idProducto', '=', 'INS.IdProducto')
            ->leftJoin('farmMovimiento AS FM', function ($join) {
                $join->on('farmMovimientoDetalle.MovNumero', '=', 'FM.MovNumero');
                $join->on('farmMovimientoDetalle.MovTipo', '=', 'FM.MovTipo');
            })
            // ->groupBy('Cantidad')
            ->where('FM.idEstadoMovimiento', 1);

        isset($request['IdTipoSalida']) && $query->where('farmMovimientoDetalle.IdTipoSalidaBienInsumo',  $request['IdTipoSalida']);
        // isset($request['fechaInicio']) && $query->whereDate('FM.fechaCreacion', '>=', $request['fechaInicio']);
        isset($request['fechaFin']) && $query->whereDate('FM.fechaCreacion', '<=', $request['fechaFin']);
        isset($request['atencionIds']) && $query->where(function ($q) use ($atencionNros) {
            $q->whereIn('FMV.idCuentaAtencion', $atencionNros);
            $q->whereIn('FMNI.idCuentaAtencion', $atencionNros, 'or');
        });
        isset($request['codigo']) && $query->where('INS.Codigo', $request['codigo']);
        isset($request['lote']) && $query->where('farmMovimientoDetalle.Lote', $request['lote']);
        isset($request['DocumentoNumero']) && $query->where('FM.DocumentoNumero', '=', $request['DocumentoNumero']);
        $query->where(function ($q) use ($request) {
            $q->where(function ($q) use ($request) {
                $q->where('IdAlmacenDestino', $request['almacenId']);
                $q->where('FM.MovTipo', 'E');
            });
            $q->orWhere(function ($q) use ($request) {
                $q->where('IdAlmacenOrigen', $request['almacenId']);
                $q->where('FM.MovTipo', 'S');
            });
        });

        $cant = $query->first();

        return $cant->Cantidad ?? 0;
    }
}
