<?php

namespace Modules\Procedimiento\Http\Controllers;

use App\SIGH\Models\Common\Receta;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\ConsultaExterna\Http\Requests\EgresoRequest;
use Modules\ConsultaExterna\Http\Requests\AnularEgresoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionConsultaResource;;
use Modules\ConsultaExterna\Models\TiempoAtencion;
use Modules\Procedimiento\Http\Requests\BuscarSolicitudRequest;
use Modules\Procedimiento\Http\Requests\OrdenProcedimientoRequest;
use Modules\Procedimiento\Http\Resources\AtencionShowResource;
use Modules\Procedimiento\Http\Resources\DatosOrdenResource;
use Modules\Procedimiento\Http\Resources\EgresoResource;
use Modules\Procedimiento\Http\Resources\OrdenProcedimientoResource;
use Modules\Procedimiento\Http\Resources\OrdenShowResource;
use Modules\Procedimiento\Http\Resources\SolicitudShowResource;
use Modules\Procedimiento\Models\AtencionProcedimiento;
use Modules\Procedimiento\Models\Orden;

class OrdenProcedimientoController extends Controller
{
    public function index(Request $request)
    {
        $empleado = Empleado::find(auth()->id());
        $IdMedico = $empleado->Medico->IdMedico ?? 0;

        /*$query = Orden::with([
            'FuenteFinanciamiento',
            'ServicioIngreso',
            'Paciente.TipoNumeracion',
            'Estancias.Servicio',
            'Cuenta.Estado',
            'Cuenta.UsuarioCrea',
            'Estado',
            'AtencionCe',
            'MedicoIngreso.Empleado',
            'Firma',
        ])*/
        $query = Orden::when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaRegistro', $request->Fecha);
        });

        $query->when($request->IdServicio, function ($query) use ($request) {
            return $query->where('IdServicioIngreso', $request->IdServicio);
        });

        $query->when($request->BuscarPor == 'NroCuenta' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->where('IdCuentaAtencion', $request->BuscarTexto);
        });

        $query->when($request->BuscarPor == 'NroDocumento' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroDocumento', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'NroHistoriaClinica' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                return $query->where('NroHistoriaClinica', $request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor == 'ApellidosNombres' && $request->BuscarTexto, function ($query) use ($request) {
            return $query->whereHas('Paciente', function ($query) use ($request) {
                $ApellidosNombres = str_replace(" ", "", $request->BuscarTexto);
                return $query->whereRaw("CONCAT(Pacientes.ApellidoPaterno, Pacientes.ApellidoMaterno, Pacientes.PrimerNombre) like '%$ApellidosNombres%'");
            });
        });

        if (!$this->esAuditoreCe()) {
            $query->where('IdMedicoAtiende', $IdMedico);
        }

        $sort = $request->Orden ? strtolower($request->Orden) : 'desc';

        $data = $query
            ->orderBy('FechaRegistro', $sort)
            //->orderBy('HoraIngreso', $sort)
            ->paginate($request->itemsPerPage ?? 10);




        return OrdenProcedimientoResource::collection($data);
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
            'DiagnosticosIngresoProc.OrdenDx',

            'DiagnosticosEgresoProc',
            'DiagnosticosEgresoProc.Diagnostico',
            'DiagnosticosEgresoProc.SubClasificacionDx',
            'DiagnosticosEgresoProc.OrdenDx',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

        ];

        if ($orden->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            $orden->AtencionProcedimiento->load($relaciones);
        } else {
            $orden->load($relaciones);
        }
        

        if(request()->ria) {
            TiempoAtencion::registraInicio(TiempoAtencion::TIPO_RECURSO_ATENCION, $orden->IdAtencion, auth()->id());
        }

        return new OrdenShowResource($orden);

    }

    public function show2(AtencionProcedimiento $atencion)
    {
        $atencion->load([

            'DiagnosticosIngresoImg',
            'DiagnosticosIngresoImg.Diagnostico',
            'DiagnosticosIngresoImg.SubClasificacionDx',
            'DiagnosticosIngresoImg.OrdenDx',

            'DiagnosticosEgresoImg',
            'DiagnosticosEgresoImg.Diagnostico',
            'DiagnosticosEgresoImg.SubClasificacionDx',
            'DiagnosticosEgresoImg.OrdenDx',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',
            //'SolicitudProcedimiento',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

            'DocInformeProcedimiento',

        ]);

        if(request()->ria) {
            TiempoAtencion::registraInicio(TiempoAtencion::TIPO_RECURSO_ATENCION, $atencion->IdAtencion, auth()->id());
        }

        return new AtencionShowResource($atencion);
    }

    public function getConsulta(AtencionProcedimiento $atencion)
    {
        return new AtencionConsultaResource($atencion);
    }


    public function saveEgreso(EgresoRequest $request, AtencionProcedimiento $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->saveEgresoImagenologia($request);

            TiempoAtencion::registraFin(TiempoAtencion::TIPO_RECURSO_ATENCION, $atencion->IdAtencion, auth()->id());

            // return new EgresoResource($atencion);
            DB::connection('sigh')->commit();
            return new EgresoResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function deleteEgreso(AnularEgresoRequest $request, AtencionProcedimiento $atencion)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencion->deleteEgresoImagenologia();
            DB::connection('sigh')->commit();
            return new EgresoResource($atencion);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function saveDatosOrden(Request $request, Orden $orden) // ok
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


}
