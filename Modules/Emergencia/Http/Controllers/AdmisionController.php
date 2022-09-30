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
use Modules\Emergencia\Http\Resources\AtencionDetalleResource;
use Modules\Emergencia\Http\Resources\AtencionListResource;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoServicio;

class AdmisionController extends Controller
{
    public function atenciones(Request $request)
    {
        $data = Atencion::allEmergencia($request);
        return response()->json($data);
        // return response()->json(['data' => $data]);
    }

    public function atencionesOld(Request $request)
    {
        $Fecha = $request->Fecha;
        $NroCuenta = $request->NroCuenta;
        $NroDocumento = $request->NroDocumento;
        $IdServicioEgreso = $request->IdServicio;
        $NroHistoria = $request->NroHistoria;
        $Apellidos = $request->Apellidos;


        $query = Atencion::with([
            'paciente.tipoNumeracionHistoria',
            'servicioIngreso',
            'fuenteFinanciamiento'
        ]);
        // ->join('Pacientes', 'Pacientes.IdPaciente', 'Atenciones.IdPaciente');

        $query->whereIn('idTipoServicio', [2, 4]);
        $query->where('EsPacienteExterno', '<>', 1);

        $query->whereHas('paciente', function ($query) use($NroDocumento, $NroHistoria, $Apellidos){

            $query->where('IdDocIdentidad', 1);
            if($NroDocumento) $query->where('NroDocumento', $NroDocumento);
            if($NroHistoria) $query->where('NroHistoriaClinica', $NroHistoria);
            if($Apellidos) $query->whereRaw(DB::raw("CONCAT(ApellidoPaterno, ApellidoMaterno,PrimerNombre) like '%$Apellidos%'"));
            return $query;
        });


        if($NroCuenta) $query->where('IdCuentaAtencion', $NroCuenta);
        if($Fecha) $query->whereDate('FechaIngreso', $Fecha);

        $query->where('IdServicioEgreso', $IdServicioEgreso);


        $query->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc');
            // ->orderBy('Pacientes.ApellidoPaterno')
            // ->orderBy('Pacientes.ApellidoMaterno')
            // ->orderBy('Pacientes.PrimerNombre');

        $data = $query->paginate(10);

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

        $data = new AtencionDetalleResource($atencion);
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
            $IdAtencion = $admin->agregarDatos();
            return response()->json('Datos Guardados!');

            DB::connection('sqlsrv_sigh')->commit();
            return response()->json('Datos Guardados!');
        } catch (\Exception $e) {
            DB::connection('sqlsrv_sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function modificar(RegitrarAdminHosRequest $request, Atencion $atecion)
    {
        // RegitrarAdminHosRequest = validarDatosObligatorios() + validarReglas()
        DB::connection('sqlsrv_sigh')->beginTransaction();
        try {
            $miOpcion = sghOpciones::sghAgregar;
            $IdTipoServicio = $request['registro.IdTipoServicio'];

            $admin = new AdmisionEmergenciaAgregar($miOpcion, $IdTipoServicio);
            $admin->cargarDatos();
            $IdAtencion = $admin->agregarDatos();
            return response()->json('Datos Guardados!');

            DB::connection('sqlsrv_sigh')->commit();
            return response()->json('Datos Guardados!');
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

    public function validateAddTransf(Request $request)
    {

        $request->validate([
            'IdMedicoOrdena' => 'required',
            'IdServicioRecepcion' => 'required',
            'IdMedicoRecepcion' => 'required',
            'FechaRecepcion' => 'required|date_format:Y-m-d\TH:i',
        ]);

        return response()->noContent();
    }


}
