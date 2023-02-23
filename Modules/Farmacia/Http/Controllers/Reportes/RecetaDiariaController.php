<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Exports\CommonExport;
use App\Http\Controllers\Controller;
use App\Models\Auditoria;
use App\Models\Farmacia\FarmAlmacen;
use App\Models\Servicio;
use App\SIGH\Models\Maestra\RecetaEstado;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Farmacia\Http\Resources\RecetaDiariaResource;

class RecetaDiariaController extends Controller
{
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        return RecetaDiariaResource::collection($records->paginate($request->per_page));
    }
    public function filters(Request $request)
    {
        $meta['farmacias'] = FarmAlmacen::DisplaySelect();
        $meta['estados'] = RecetaEstado::DisplaySelect();
        $meta['medicos'] = User::Orderby('ApellidoPaterno')->Orderby('ApellidoMaterno')->whereHas('medico')
            ->DisplaySelect();
        $meta['serviciosDestino'] = Servicio::OrderBy('Nombre')->DisplaySelect();
        return response()->json($meta);
    }
    public function donwload(Request $request, $type)
    {
        $resources = [];
        $resources['records'] = RecetaDiariaResource::collection($this->getRecords($request->all())->get())->toArray($request);
        $resources['headers'] = $this->headersExcel();
        Auditoria::Registrar(auth()->user()->IdEmpleado, 'FARMOVIMIENTO', 'GEN_EXCEL_MOV_FARM', '');


        return (new CommonExport())->resources($resources)->download('Movimientos de farmacia' . Carbon::now() . '.xlsx');
    }

    private function getRecords(array $request)
    {
        ini_set('memory_limit', '-1');
        $atencionNros = isset($request['atencionIds']) ? explode(",", $request['atencionIds']) : null;
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
        $farmaciaId = $request['farmaciaId'];
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        $query = DB::connection('sqlsrv_sigh')->table('RecetaCabecera AS FRC')
            ->selectRaw("FRC.idReceta as idRecetaRaw,FRC.FechaReceta,FRE.idEstado as RidEstado,FRE.Estado as REstado, FMV.*, TC.Concepto as tipoConcepto,
              FO.descripcion AS origen, FD.descripcion AS destino,
              FM.idEstadoMovimiento, FM.DocumentoNumero AS nroDoc,
              CONCAT(FRP.ApellidoPaterno, ' ',FRP.ApellidoMaterno, ' ',FRP.PrimerNombre, ' ', FRP.SegundoNombre) AS paciente,
              FRP.Telefono,
              FRSER.Nombre AS servicioIngreso,FRTS.Descripcion AS TipoServicioText, FRTS.Color AS TipoServicioColor,
              [FMV].tipoVenta AS tipoOperacion,FRC.idCuentaAtencion AS idCuentaAtencionCust,
              CASE WHEN [FRMED].IdEmpleado IS NOT NULL THEN
                        CONCAT(FRMEDEMP.ApellidoPaterno, ' ',FRMEDEMP.ApellidoMaterno, ' ',FRMEDEMP.Nombres)
              END AS prescriptor,
              CASE WHEN [FMEMP].IdEmpleado IS NOT NULL THEN
                        CONCAT(FMEMP.ApellidoPaterno, ' ',FMEMP.ApellidoMaterno, ' ',FMEMP.Nombres)
              END AS dispensador,
              FRCATFF.Descripcion AS fuenteFinanciamiento,
              FM.fechaCreacion
            ")
            // ->with(['movimiento.venta', 'insumo'])
            ->leftJoin('RecetaEstados AS FRE', 'FRC.idEstado', '=', 'FRE.idEstado')
            ->leftJoin('Atenciones as FRCAT', 'FRC.idCuentaAtencion', '=', 'FRCAT.IdCuentaAtencion')
            ->leftJoin('FuentesFinanciamiento as FRCATFF', 'FRCAT.idFuenteFinanciamiento', '=', 'FRCATFF.IdFuenteFinanciamiento')
            ->LeftJoin('TiposServicio AS FRTS', 'FRCAT.IdTipoServicio', '=', 'FRTS.IdTipoServicio')
            ->leftJoin('Pacientes AS FRP', 'FRCAT.IdPaciente', '=', 'FRP.IdPaciente')
            ->leftJoin('Servicios as FRSER', 'FRC.idServicioReceta', '=', 'FRSER.IdServicio')
            ->leftJoin('Medicos as FRMED', 'FRC.idMedicoReceta', '=', 'FRMED.IdMedico')
            ->leftJoin('Empleados as FRMEDEMP', 'FRMED.IdEmpleado', '=', 'FRMEDEMP.IdEmpleado')
            ->leftJoin('farmMovimientoVentas AS FMV', 'FRC.idReceta', '=', 'FMV.idReceta')
            ->leftJoin('farmMovimiento AS FM', function ($join) {
                $join->on('FMV.movNumero', '=', 'FM.MovNumero');
                $join->on('FMV.movTipo', '=', 'FM.MovTipo');
            })
            ->leftJoin('farmTipoConceptos as TC', 'FM.idTipoConcepto', '=', 'TC.idTipoConcepto')
            ->leftJoin('farmAlmacen as FO', 'FM.idAlmacenOrigen', '=', 'FO.idAlmacen')
            ->leftJoin('farmAlmacen as FD', 'FM.idAlmacenDestino', '=', 'FD.idAlmacen')
            ->leftJoin('Empleados as FMEMP', 'FM.idUsuario', '=', 'FMEMP.IdEmpleado')
            ->orderBy('FRC.FechaReceta', 'DESC')
            ->orderBy('FM.MovNumero', 'DESC')
            ->whereRaw("FRC.IdPuntoCarga = 5")
            ->whereRaw("FRC.FechaReceta BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        if ($request['atencionIds']) {
            $query->where(function ($q) use ($atencionNros) {
                $q->whereIn('FMV.idCuentaAtencion', $atencionNros);
                $q->whereIn('FRC.idCuentaAtencion', $atencionNros, 'or');
            });
        }
        isset($request['empleadoId']) && $query->where('FRMEDEMP.IdEmpleado',  $request['empleadoId']);
        isset($request['DocumentoNumero']) && $query->where('FM.DocumentoNumero',  $request['DocumentoNumero']);
        isset($request['estadoId']) && $query->where('FRC.idEstado',  $request['estadoId']);
        if ($farmaciaId) {
            $query->where(function ($q) use ($farmaciaId) {
                $q->where('FM.idAlmacenDestino', $farmaciaId);
                $q->orWhere('FM.idAlmacenOrigen', $farmaciaId);
            });
        }
        return $query;
    }

    private  function headersExcel(): array
    {
        return [
            [
                'text' => "N°Receta", 'value' => "idReceta",
            ],
            [
                'text' => "F.Reg.Orden", 'value' => "fechaRegReceta",
            ],
            [
                'text' => "F.Despacho", 'value' => "fechaRegDespacho",
            ],
            [
                'text' => "N° Mov", 'value' => "movNumero",
            ],
            [
                'text' => "Concepto", 'value' => "tipoConcepto",
            ],
            [
                'text' => "TipoOperacion", 'value' => "tipoOperacion",
            ],
            [
                'text' => "N° Doc", 'value' => "DocumentoNumero",
            ],
            [
                'text' => "Farmacia", 'value' => "origen",
            ],
            [
                'text' => "Prescriptor", 'value' => "prescriptor",
            ],
            [
                'text' => "Serv.Ing", 'value' => "servicioIngreso",
            ],
            [
                'text' => "Paciente", 'value' => "pacienteName",
            ],
            [
                'text' => "Telefono", 'value' => "telefono",
            ],
            [
                'text' => "N°Cuenta", 'value' => "idAtencion",
            ],
            [
                'text' => "FF", 'value' => "fuenteFinanciamiento",
            ],
            [
                'text' => "Estado", 'value' => "estadoText",
            ],
            [
                'text' => "Dispensador", 'value' => "dispensador",
            ],
        ];
    }
}
