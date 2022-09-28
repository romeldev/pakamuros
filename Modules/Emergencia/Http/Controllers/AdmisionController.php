<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Models\SisFiliacion;
use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\AtencionDatosAdicionales;
use App\SIGH\SIGHCommon\AtencionDiagnostico;
use App\SIGH\SIGHCommon\AtencionEmergencia;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\FactOrdenServicio;
use App\SIGH\SIGHCommon\HistoriaClinica;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\PacienteDatosAdd;
use App\SIGH\SIGHGalen\AdmisionEmergenciaAgregar;
use App\SIGH\SIGHGalen\AdmisionHospDetalle;
use App\SIGH\SIGHNegocios\ReglasAdmision;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Emergencia\Http\Requests\RegitrarAdminHosRequest;
use Modules\Emergencia\Http\Resources\AtencionEmergenciaDetalleResource;
use Modules\Emergencia\Http\Resources\AtencionListResource;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoServicio;

class AdmisionController extends Controller
{
    public function atenciones()
    {
        $NroDocumento = '';
        $IdServicioEgreso = '249';

        $query = Atencion::with(['paciente', 'servicioIngreso'])
        ->join('Pacientes', 'Pacientes.IdPaciente', 'Atenciones.IdPaciente');

        $query->whereIn('idTipoServicio', [2, 4]);
        $query->where('EsPacienteExterno', '<>', 1);

        $query->whereHas('paciente', function ($query) use($NroDocumento){
            if($NroDocumento){
                return $query->where('IdDocIdentidad', 1)->where('NroDocumento', $NroDocumento);
            }else{
                return $query->where('IdDocIdentidad', 1);
            }
        });

        if($IdServicioEgreso) $query->where('IdServicioEgreso', $IdServicioEgreso);

        $data = $query->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->orderBy('Pacientes.ApellidoPaterno')
            ->orderBy('Pacientes.ApellidoMaterno')
            ->orderBy('Pacientes.PrimerNombre');

        $data = $query->paginate(10);

        $data = Atencion::orderBy('FechaIngreso', 'desc')->limit(10)->get();

        return AtencionListResource::collection($data);
    }

    public function show($IdAtencion)
    {
        $atencion = Atencion::with([
            'paciente.historia',
            'cuentaAtencion',
            'historiaSolicitada',
            'atencionDiagnosticos.diagnostico',
            'factOrdenServicio',
        ])->find($IdAtencion);

        $factOrdenServicio = FactOrdenServicio::with([
            'factOrdenServicioPago.facturacionServicioPagos',
            'facturacionServicioDespachos',
            'facturacionServicioFinanciamiento'
        ])->find($atencion->factOrdenServicio->IdOrden);

        $data = new AtencionEmergenciaDetalleResource($atencion);
        return response()->json($data);
    }

    public function registrar(RegitrarAdminHosRequest $request)
    {
        // RegitrarAdminHosRequest = validarDatosObligatorios() + validarReglas()
        DB::connection('sqlsrv_sigh')->beginTransaction();
        try {
            $miOpcion = sghOpciones::sghAgregar;
            $IdTipoServicio = $request['registro.IdTipoServicio'];

            $admin = new AdmisionEmergenciaAgregar($miOpcion, $IdTipoServicio);
            $admin->cargarDatos();
            $admin->agregarDatos();
            // dd('para guardar');
            DB::connection('sqlsrv_sigh')->commit();
            dd('guardado!');

        } catch (\Exception $e) {
            DB::connection('sqlsrv_sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function registrarOld(Request $request)
    {
        $miOpcion = sghOpciones::sghAgregar;
        $IdTipoServicio = $request['registro.IdTipoServicio'];

        $admisionHospDetalle = new AdmisionHospDetalle(
            $miOpcion,
            $IdTipoServicio,
        );

        $admisionHospDetalle->validarDatosObligatorios($request);

        $admisionHospDetalle->cargarDatosAlObjetosDeDatos($request);

        $admisionHospDetalle->validarReglas($request);

        // ValidarDiasInternamiento (blank)
        $admisionHospDetalle->AgregarDatos();

        dd('validacon ok');


        $data = $request->all();
        return response()->json($data);
    }
}
