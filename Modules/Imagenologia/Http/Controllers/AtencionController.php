<?php

namespace Modules\Imagenologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Models\Empleado;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\ConsultaExterna\Http\Requests\EgresoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionResource;
use Modules\ConsultaExterna\Http\Requests\AnularEgresoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionConsultaResource;
use Modules\ConsultaExterna\Models\TiempoAtencion;
use Modules\Imagenologia\Http\Resources\AtencionProcedimientoDatosAdicionalesResource;
use Modules\Imagenologia\Http\Resources\AtencionShowResource;
use Modules\Imagenologia\Http\Resources\EgresoResource;
use Modules\Imagenologia\Models\AtencionImagenologia;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $empleado = Empleado::find(auth()->id());
        $IdMedico = $empleado->Medico->IdMedico ?? 0;

        $query = AtencionImagenologia::with([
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
        ])
            ->where('IdTipoServicio', [TipoServicio::CONSULTA_EXTERNA])
            ->where('EsPacienteExterno', '<>', 1);

        $query->when($request->Fecha, function ($query) use ($request) {
            return $query->whereDate('FechaIngreso', $request->Fecha);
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
            $query->where('IdMedicoIngreso', $IdMedico);
        }

        $sort = $request->Orden ? strtolower($request->Orden) : 'desc';

        $data = $query
            ->orderBy('FechaIngreso', $sort)
            ->orderBy('HoraIngreso', $sort)
            ->paginate($request->itemsPerPage ?? 10);




        return AtencionResource::collection($data);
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

    public function show(AtencionImagenologia $atencion)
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
            'AtencionProcedimientoDatosAdicionales',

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

    public function getConsulta(AtencionImagenologia $atencion)
    {
        return new AtencionConsultaResource($atencion);
    }


    public function saveEgreso(EgresoRequest $request, AtencionImagenologia $atencion)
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

    public function deleteEgreso(AnularEgresoRequest $request, AtencionImagenologia $atencion)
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

    public function saveDatosAdicionales(Request $request, AtencionImagenologia $atencion)
    {
        DB::beginTransaction();
        try {
            $atencion->saveProcedimientosDatosAdicionales($request);
            DB::commit();
            return new AtencionProcedimientoDatosAdicionalesResource($atencion->AtencionProcedimientoDatosAdicionales);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


}
