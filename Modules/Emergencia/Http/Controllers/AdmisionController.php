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
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoServicio;

class AdmisionController extends Controller
{
    public function atenciones() {

        $data = Atencion::orderBy('FechaIngreso', 'desc')->limit(10)->get();
        return response()->json($data);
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

        return response()->json($factOrdenServicio);
    }



    public function buscarPaciente(Request $request)
    {
        $request->validate([
            'tipo_busqueda' => 'required',
            'numero_dni' => 'required_if:tipo_busqueda,dni',
            'numero_historia' => 'required_if:tipo_busqueda,historia',

            'apellido_paterno' => 'required_if:tipo_busqueda,nombres_apellidos',

            'afiliacion_tipo' => 'required_if:tipo_busqueda,sis',
            'afiliacion_codigo' => 'required_if:tipo_busqueda,sis',
            'afiliacion_formato' => 'required_if:tipo_busqueda,sis',
            'afiliacion_contrato' => 'required_if:tipo_busqueda,sis',
        ]);

        $result = [];

        if($request->tipo_busqueda=='dni'){
            $result = Paciente::where([
                'IdDocIdentidad' => 1,
                'NroDocumento' => $request->numero_dni,
            ])->get();
        }

        if($request->tipo_busqueda=='historia'){
            $result = Paciente::whereIn('IdTipoNumeracion', [1,2,3])
                ->where('NroHistoriaClinica', $request->numero_historia)->get();
        }

        if($request->tipo_busqueda=='nombres_apellidos'){
            // $result = Procedure::PacientesFiltrarTodosSoloHistoriasDefinit_rap(...$params);

            $query = Paciente::whereHas('HistoriaClinica', function($query){
                        return $query->where('IdEstadoHistoria', 1);
                    })
                    ->whereIn('IdTipoNumeracion', [1, 2, 3] );

            if($request->numero_historia) $query->where('NroHistoriaClinica', $request->numero_historia);
            if($request->numero_dni) $query->where('NroDocumento', $request->numero_dni)->where('IdDocIdentidad', 1);
            if($request->apellido_paterno) $query->where('ApellidoPaterno', 'like', "%$request->apellido_paterno%");
            if($request->apellido_materno) $query->where('ApellidoMaterno', 'like', "%$request->apellido_materno%");
            if($request->primer_nombre) $query->where('PrimerNombre', 'like', "%$request->primer_nombre%");
            if($request->segundo_nombre) $query->where('SegundoNombre', 'like', "%$request->segundo_nombre%");

            $query->orderBy('ApellidoPaterno');
            $query->orderBy('ApellidoMaterno');
            $query->orderBy('PrimerNombre');
            $query->orderBy('SegundoNombre');
            $result = $query->limit(10)->get();
        }

        if($request->tipo_busqueda=='sis'){
            try {
                $asegurado = SisFiliacion::buscarAsegurados(
                    $request->afiliacion_codigo,
                    $request->afiliacion_tipo, //codTabla
                    $request->afiliacion_formato,
                    $request->afiliacion_contrato,
                    $request->afiliacion_correlativo
                );

                if($asegurado){
                    $result = [ $this->formatAsegurado($asegurado)];
                }

            } catch (Exception $e) {
                $result = [];
            }
        }

        if($request->tipo_busqueda=='sis_dni'){
            // try {
            //     if ($asegurado = SisFiliacion::buscarAseguradosDocIdent($docType, $nroDoc)) {
            //         $rpta = ['status' => 200, 'message' => 'OK', 'asegurado' => $asegurado];
            //         return $rpta;
            //     } else {
            //         return ['status' => 200, 'message' => 'Asegurado no encontrado en SIS'];
            //     }
            // } catch (Exception $e) {
            //     return ['status' => 500, 'message' => $e->getMessage()];
            // }


            // try {
            //     if ($asegurado = SisFiliacion::buscarAsegurados($disa, $codTabla, $tipoFormato, $nroContrato, $correlativo)) {
            //         $oAsegurado = $this->registrarActualizarAsegurado($asegurado);
            //         return response()->json(['status' => 200, 'message' => 'OK', 'asegurado' => $oAsegurado]);

            //     } else {
            //         return ['status' => 200, 'message' => 'Búsqueda no ha arrojado resultados'];
            //     }
            // } catch (Exception $e) {
            //     return ['status' => 500, 'message' => $e->getMessage()];
            // }

        }

        return response()->json(['data' => $result]);
    }

    private function formatAsegurado($asegurado)
    {
        $oAsegurado = SisFiliacion::find($asegurado[0]) ?? new SisFiliacion();

        $item = (object) [];
        $item->IdSiasis = $asegurado[0];
        $item->Codigo = $asegurado[1];
        $item->AfiliacionDisa = $asegurado[2];
        $item->AfiliacionTipoFormato = $asegurado[3];
        $item->AfiliacionNroFormato = $asegurado[4];
        $item->AfiliacionNroIntegrante = strlen($asegurado[5]) == 0 ? null : $asegurado[5];
        $item->IdDocIdentidad = $asegurado[6];
        $item->CodigoEstablAdscripcion = $asegurado[7];
        $item->AfiliacionFecha = $asegurado[8];
        $item->ApellidoPaterno = $asegurado[9];
        $item->ApellidoMaterno = $asegurado[10];
        $item->PrimerNombre = $asegurado[11];
        $item->SegundoNombre = $asegurado[12];
        $item->IdTipoSexo = $asegurado[13];
        $item->FechaNacimiento = $asegurado[14];
        $item->IdDistritoDomicilio = $asegurado[15];
        $item->Estado = $asegurado[16];
        $item->Fbaja = $asegurado[17];
        $item->NroDocumento = ($oAsegurado->DocumentoTipo == "1") ? (strlen($asegurado[18]) > 0 ? $asegurado[18] : $oAsegurado->AfiliacionNroFormato) : null;
        return (array) $item;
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
