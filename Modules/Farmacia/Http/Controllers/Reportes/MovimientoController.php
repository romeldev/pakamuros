<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Exports\CommonExport;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Http\Resources\Farm\MovResource;
use App\Models\Facturacion\FarmMovimientoDetalle;
use App\Models\Farmacia\FarmAlmacen;
use App\Models\Servicio;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        return MovResource::collection($records->paginate($request->per_page));
    }
    public function filters(Request $request)
    {
        $meta['farmacias'] = FarmAlmacen::DisplaySelect();
        $meta['empleados'] = User::Orderby('ApellidoPaterno')->Orderby('ApellidoMaterno')->CanBarItem(['MovimientoHistoria'])
            ->DisplaySelect();
        $meta['serviciosDestino'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        return response()->json($meta);
    }
    public function donwload(Request $request, $type)
    {
        $resources = [];
        $resources['records'] = MovResource::collection($this->getRecords($request->all())->get())->toArray($request);
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'FARMOVIMIENTO', 'GEN_EXCEL_MOV_FARM', '');


        return (new CommonExport())->resources($resources, 'excel.Farmacia.Movimientos')->download('Movimientos de farmacia' . Carbon::now() . '.xlsx');
    }

    private function getRecords(array $request)
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $codigo = isset($request['codigo']) ? explode(",", $request['codigo']) : null;
        $empleadosId = json_decode($request['empleadosId']);
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
        $farmaciaId = $request['farmaciaId'];
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        $query = DB::connection('sqlsrv_sigh')->table('farmMovimientoDetalle')
            ->selectRaw("
              farmMovimientoDetalle.* ,TC.Concepto as tipoConcepto, FO.descripcion AS origen, FD.descripcion AS destino,
              INS.Codigo , INS.Nombre as insumo, FM.idEstadoMovimiento, FM.DocumentoNumero AS nroDoc,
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
            // ->with(['movimiento.venta', 'insumo'])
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
            ->orderBy('farmMovimientoDetalle.Item')
            ->whereRaw("FM.fechaCreacion BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        if ($request['atencionIds']) {
            $query->where(function ($q) use ($atencionNros) {
                $q->whereIn('FMV.idCuentaAtencion', $atencionNros);
                $q->whereIn('FMNI.idCuentaAtencion', $atencionNros, 'or');
            });
        }
        if ($request['codigo']) {
            $query->whereIn('INS.Codigo', $codigo);
        }
        if ($request['empleadosId']) {
            $query = $query->whereIn('IdEmpleadoArchivo', $empleadosId);
        }
        if ($request['DocumentoNumero']) {
            $query = $query->where('FM.DocumentoNumero', '=', $request['DocumentoNumero']);
        }
        if ($farmaciaId) {
            $query->where(function ($q) use ($farmaciaId) {
                $q->where('FM.idAlmacenDestino', $farmaciaId);
                $q->orWhere('FM.idAlmacenOrigen', $farmaciaId);
            });
        }
        return $query;
    }
}
