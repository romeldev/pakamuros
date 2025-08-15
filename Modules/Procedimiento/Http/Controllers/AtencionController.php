<?php

namespace Modules\Procedimiento\Http\Controllers;

use App\SIGH\Models\Common\Receta;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\ConsultaExterna\Models\TiempoAtencion;
use Modules\Procedimiento\Http\Requests\AnularEgresoRequest;
use Modules\Procedimiento\Http\Requests\AnularOrdenRequest;
use Modules\Procedimiento\Http\Requests\BuscarSolicitudRequest;
use Modules\Procedimiento\Http\Requests\EgresoRequest;
use Modules\Procedimiento\Http\Requests\OrdenProcedimientoRequest;
use Modules\Procedimiento\Http\Resources\AtencionDiagnosticoResource;
use Modules\Procedimiento\Http\Resources\DatosOrdenResource;
use Modules\Procedimiento\Http\Resources\EgresoResource;
use Modules\Procedimiento\Http\Resources\OrdenProcedimientoResource;
use Modules\Procedimiento\Http\Resources\OrdenShowResource;
use Modules\Procedimiento\Http\Resources\SolicitudShowResource;
use Modules\Procedimiento\Models\Orden;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $empleado = Empleado::find(auth()->id());
        $IdMedico = $empleado->Medico->IdMedico ?? 0;

        $query = Orden::with([
            'AtencionProcedimiento.Estado',
            'AtencionProcedimiento.AtencionCe',
            'Paciente',
            'ServicioAtiende',
            'MedicoAtiende.Empleado',
        ]);

        $query->when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaRegistro', $request->Fecha);
        });

        $query->when($request->IdServicio, function ($query) use ($request) {
            return $query->where('IdServicioAtiende', $request->IdServicio);
        });

        $query->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('AtencionProcedimiento', function($query) {
                return $query->where('IdCuentaAtencion', request()->BuscarTexto);
            });
            
        });

        $query->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->where('NroDocumento', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) {
            $ApellidosNombres = str_replace(" ", "", request()->BuscarTexto);
            return $query->whereRaw("CONCAT(ApellidoPaterno, ApellidoMaterno, Nombres) like '%$ApellidosNombres%'");
        });

        if (!$this->esAuditoreCe()) {
            $query->where('IdMedicoAtiende', $IdMedico);
        }

        $sort = $request->Orden ? strtolower($request->Orden) : 'desc';

        $data = $query
            ->where('Estado', true)
            ->orderBy('FechaRegistro', $sort)
            //->orderBy('HoraIngreso', $sort)
            ->paginate($request->itemsPerPage ?? 10);




        return OrdenProcedimientoResource::collection($data);
    }

    public function store(OrdenProcedimientoRequest $request){
        DB::beginTransaction();
        try {
            $orden = (new Orden())->saveData($request);
            DB::commit();
            return new OrdenProcedimientoResource($orden);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }

    }

    public function esAuditoreCe()
    {
        $empleado = Empleado::find(auth()->id());
        if ($empleado == null) return false;

        $rol = $empleado->roles()->where('Roles.IdRol', 1158)->first();
        $ce = $rol ? $rol->BarItems()
            ->where('Clave', 'AtencionesCE')
            ->wherePivot('Consultar', 1)
            ->first() : null;
        return $ce ? true : false;
    }

    public function show(Orden $orden)
    {   
        $relaciones = [

            'DiagnosticosIngresoProc',
            'DiagnosticosIngresoProc.Diagnostico',
            'DiagnosticosIngresoProc.SubClasificacionDx',

            'DiagnosticosEgresoProc',
            'DiagnosticosEgresoProc.Diagnostico',
            'DiagnosticosEgresoProc.SubClasificacionDx',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',

            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',
            'RecetasFarm.Detalles.Via',
            'RecetasFarm.Detalles.FrecuenciaModel',
            'RecetasFarm.Detalles.diagnostico',

            'RecetasServ.Estado',
            'RecetasServ.PuntoCarga',
            'RecetasServ.Detalles.Item',
            'RecetasServ.Detalles.diagnostico'

        ];

        if ($orden->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            $orden->AtencionProcedimiento->load($relaciones);
        } else {
            $orden->load($relaciones);
            
        }
        

        if(request()->ria && $orden->EsConsultaExterna) {
            TiempoAtencion::registraInicio(TiempoAtencion::TIPO_RECURSO_ATENCION, $orden->IdAtencion, auth()->id());
        }

        return new OrdenShowResource($orden);

    }

    public function saveEgreso(EgresoRequest $request, Orden $orden)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $orden->saveEgresoProcedimiento($request);

            if($orden->EsConsultaExterna)TiempoAtencion::registraFin(TiempoAtencion::TIPO_RECURSO_ATENCION, $orden->AtencionProcedimiento->IdAtencion, auth()->id());

            DB::connection('sigh')->commit();
            return new EgresoResource($orden);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteEgreso(AnularEgresoRequest $request, Orden $orden)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $orden->deleteEgresoProcedimiento();
            DB::connection('sigh')->commit();
            return new EgresoResource($orden);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveDatosOrden(Request $request, Orden $orden)
    {
        DB::beginTransaction();
        try {
            $orden->saveDatosOrden($request);
            DB::commit();
            return new DatosOrdenResource($orden);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function buscarSolicitud(BuscarSolicitudRequest $request){

        $receta = Receta::with(['Servicio','Medico','Atencion.Paciente','Evolucion.EvolucionDiagnosticos.Diagnostico','Detalles.Producto'])->find($request->IdSolicitud);
        return new SolicitudShowResource($receta);

    }

    public function copyDxIngreso(Orden $orden){
        DB::beginTransaction();
        try {
            $orden->copyDxIngreso();
            if($orden->EsConsultaExterna) $orden->AtencionProcedimiento->load('DiagnosticosEgresoProc');
            else $orden->load('DiagnosticosEgresoProc');
            DB::commit();
            return AtencionDiagnosticoResource::collection($orden->EsConsultaExterna ? $orden->AtencionProcedimiento->DiagnosticosEgresoProc : $orden->DiagnosticosEgresoProc);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function anularOrden(AnularOrdenRequest $request, Orden $orden){
        DB::beginTransaction();
        try {
            $orden->anular($request);
            DB::commit();
            return new OrdenProcedimientoResource($orden);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


}
