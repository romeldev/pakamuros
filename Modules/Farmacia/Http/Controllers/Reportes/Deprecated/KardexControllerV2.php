<?php

namespace Modules\Farmacia\Http\Controllers\Reportes\Deprecated;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\KardexResource;
use Modules\Farmacia\Models\FarmMovimientoDetalle;

class KardexControllerV2 extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request->all());
        $query->orderBy('FM.fechaCreacion', 'DESC')
            ->orderBy('FM.MovNumero', 'DESC')
            ->orderBy('farmMovimientoDetalle.Item');
        $records = $query->paginate($request->per_page ?? 10);
        return KardexResource::collection($records);
    }

    public function export(Request $request, $formato)
    {
        ini_set('memory_limit', '-1');
        $filtros = $request->all();
        $query = $this->getData($filtros);
        $query->orderBy('FM.fechaCreacion', 'ASC')
            ->orderBy('FM.MovNumero', 'DESC')
            ->orderBy('farmMovimientoDetalle.Item');
        $data = $query->get();
        //get previos
        $prevFilter = $filtros;
        $prevFilter['fechaFin'] = Carbon::parse($filtros['fechaInicio'])->subDay()->format('Y-m-d');
        unset($prevFilter['fechaInicio']);
        $prevData = $this->getData($filtros);
        $saldoIni = $prevData->where('FM.MovTipo', 'E')->sum('Cantidad') - $prevData->where('FM.MovTipo', 'S')->sum('Cantidad');
        // dd($saldoIni, $prevFilter['fechaFin']);
        if ($formato === 'pdf') {
            $mpdf = new MPDFClass(['margin_top' => 22, 'format' => 'Legal', 'orientation' => 'L']);
            $resources['records'] = KardexResource::collection($data)->resolve();
            $mpdf->loadHeaderView('farmacia::layouts.oficio.header');
            $mpdf->loadViewHeavy('farmacia::reports.kardex.kardexPdf', compact('resources', 'filtros', 'saldoIni'));
            return $mpdf->stream('Kardex de farmacia' . Carbon::now() . '.pdf');
        } else {
            $resources['records'] = KardexResource::collection($data)->resolve();
            return (new CommonExport())->resources($resources, 'farmacia::reports.kardex.kardexExcel')->download('Kardex de farmacia' . Carbon::now() . '.xlsx');
        }
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        $codigo = $request['codigo'];
        $fechaFin = $request['fechaFin'];
        ini_set('memory_limit', '-1');
        $query = FarmMovimientoDetalle::selectRaw("
            farmMovimientoDetalle.*,
            FM.idEstadoMovimiento,
            FM.DocumentoNumero AS nroDoc,
            FM.fechaCreacion,
            FO.descripcion AS origen,
            FD.descripcion AS destino,
            TC.Concepto as tipoConcepto,
            CASE WHEN [FMNI].idTipoCompra IS NOT NULL THEN
                      TCNI.descripcion
                 WHEN [FMV].tipoVenta IS NOT NULL THEN
                      [FMV].tipoVenta
            END AS tipoOperacion,
            CASE WHEN PV.ApellidoPaterno IS NOT NULL THEN
                      CONCAT(PV.ApellidoPaterno, ' ',PV.ApellidoMaterno, ' ',PV.PrimerNombre, ' ', PV.SegundoNombre)
                WHEN PMP.ApellidoPaterno IS NOT NULL THEN
                      CONCAT(PMP.ApellidoPaterno, ' ',PMP.ApellidoMaterno, ' ',PMP.PrimerNombre, ' ', PMP.SegundoNombre)
                 WHEN PNI.ApellidoPaterno IS NOT NULL THEN
                      CONCAT(PNI.ApellidoPaterno, ' ',PNI.ApellidoMaterno, ' ',PNI.PrimerNombre, ' ', PNI.SegundoNombre)
            END AS paciente
            ")
            ->leftJoin('FactCatalogoBienesInsumos as INS', 'farmMovimientoDetalle.idProducto', '=', 'INS.IdProducto')
            ->leftJoin('farmMovimiento AS FM', function ($join) {
                $join->on('farmMovimientoDetalle.MovNumero', '=', 'FM.MovNumero');
                $join->on('farmMovimientoDetalle.MovTipo', '=', 'FM.MovTipo');
            })
            ->leftJoin('farmAlmacen as FO', 'FM.idAlmacenOrigen', '=', 'FO.idAlmacen')
            ->leftJoin('farmAlmacen as FD', 'FM.idAlmacenDestino', '=', 'FD.idAlmacen')
            ->leftJoin('farmTipoConceptos as TC', 'FM.idTipoConcepto', '=', 'TC.idTipoConcepto')
            //VENTAS
            ->leftJoin('farmMovimientoVentas AS FMV', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMV.movNumero');
                $join->on('FM.MovTipo', '=', 'FMV.movTipo');
            })
            ->leftJoin('Pacientes AS PV', 'FMV.idPaciente', '=', 'PV.IdPaciente')
            //INTERVENCIONES SANITARIAS | PROGRAMAS
            ->leftJoin('farmMovimientoProgramas AS FMP', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMP.MovNumero');
                $join->on('FM.MovTipo', '=', 'FMP.MovTipo');
            })
            ->leftJoin('Pacientes AS PMP', 'FMP.idPaciente', '=', 'PMP.IdPaciente')
            //NOTAS DE INGRESO
            ->leftJoin('farmMovimientoNotaIngreso AS FMNI', function ($join) {
                $join->on('FM.MovNumero', '=', 'FMNI.MovNumero');
                $join->on('FM.MovTipo', '=', 'FMNI.MovTipo');
            })
            ->leftJoin('farmTipoCompra AS TCNI', 'FMNI.idTipoCompra', '=', 'TCNI.idTipoCompra')
            ->leftJoin('Pacientes AS PNI', 'FMNI.idPaciente', '=', 'PNI.IdPaciente');

        isset($request['fechaInicio']) && $query->whereDate('FM.fechaCreacion', '>=', $request['fechaInicio']);
        isset($request['fechaFin']) && $query->whereDate('FM.fechaCreacion', '<=', $request['fechaFin']);
        isset($request['codigo']) && $query->where('INS.Codigo', $request['codigo']);
        isset($request['almacenId']) &&  $query->where(function ($q) use ($request) {
            $q->where('FM.idAlmacenDestino', $request['almacenId']);
            $q->orWhere('FM.idAlmacenOrigen', $request['almacenId']);
        });


        return $query;
    }
}
