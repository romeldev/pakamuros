<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Classes\MPDFClass;
use App\Exports\CommonExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\KardexResource;

class KardexController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request->all())->paginate($request->per_page ?? 10);
        return KardexResource::collection($records);
    }

    public function export(Request $request, $formato)
    {
        ini_set('memory_limit', '-1');
        $data = $this->getData($request->all())->get();
        if ($formato === 'pdf') {
            $mpdf = new MPDFClass();
            $resources['records'] = KardexResource::collection($data)->resolve();
            // $html = view('farmacia::reports.kardex.excel', compact('resources'))->render();
            $mpdf->loadViewHeavy('farmacia::reports.kardex.excel', compact('resources'));
            return $mpdf->stream('Kardex de farmacia' . Carbon::now() . '.pdf');
        } else {
            $resources['records'] = KardexResource::collection($data)->resolve();
            return (new CommonExport())->resources($resources, 'farmacia::reports.kardex.excel')->download('Kardex de farmacia' . Carbon::now() . '.xlsx');
        }
    }

    private function getData($request): \Illuminate\Database\Query\Builder
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $codigo = isset($request['codigo']) ? explode(",", $request['codigo']) : null;
        $almacenId = $request['almacenId'];
        $query = DB::connection('sqlsrv_sigh')->table('farmMovimientoDetalle')
            ->selectRaw("
              farmMovimientoDetalle.*
              ,TC.Concepto as tipoConcepto,
              FO.descripcion AS origen,
              FD.descripcion AS destino,
              INS.Codigo , INS.Nombre as insumo,
              FM.idEstadoMovimiento, FM.DocumentoNumero AS nroDoc,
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
            ->leftJoin('farmMovimiento AS FM', function ($join) {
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
            ->orderBy('FM.fechaCreacion', 'DESC')
            ->orderBy('FM.MovNumero', 'DESC')
            ->orderBy('farmMovimientoDetalle.Item');
        // ->whereRaw("FM.fechaCreacion BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");

        isset($request['fechaInicio']) && $query->whereDate('FM.fechaCreacion', '>=', $request['fechaInicio']);
        isset($request['fechaFin']) && $query->whereDate('FM.fechaCreacion', '<=', $request['fechaFin']);
        isset($request['atencionIds']) && $query->where(function ($q) use ($atencionNros) {
            $q->whereIn('FMV.idCuentaAtencion', $atencionNros);
            $q->whereIn('FMNI.idCuentaAtencion', $atencionNros, 'or');
        });
        isset($request['codigo']) && $query->whereIn('INS.Codigo', $codigo);
        isset($request['empleadosId']) && $query = $query->whereIn('IdEmpleadoArchivo', json_decode($request['empleadosId']));
        isset($request['DocumentoNumero']) && $query->where('FM.DocumentoNumero', '=', $request['DocumentoNumero']);
        isset($almacenId) &&  $query->where(function ($q) use ($almacenId) {
            $q->where('FM.idAlmacenDestino', $almacenId);
            $q->orWhere('FM.idAlmacenOrigen', $almacenId);
        });

        return $query;
    }
}
