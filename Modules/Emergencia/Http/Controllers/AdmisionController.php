<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\DOAtencion;
use App\SIGH\SIGHCommon\DoAtencionDatosAdicionales;
use App\SIGH\SIGHCommon\DOAtencionDiagnostico;
use App\SIGH\SIGHCommon\DOAtencionEmergencia;
use App\SIGH\SIGHCommon\DOCuentaAtencion;
use App\SIGH\SIGHCommon\DOHistoriaClinica;
use App\SIGH\SIGHCommon\DOPaciente;
use App\SIGH\SIGHCommon\DoPacienteDatosAdd;
use App\SIGH\SIGHGalen\AdmisionHospDetalle;
use App\SIGH\SIGHNegocios\ReglasAdmision;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoServicio;

class AdmisionController extends Controller
{
    public function metaData() {
        $data = [];
        return response()->json($data);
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
            $result = Procedure::PacientesFiltraPorNroDocumentoYtipo($request->numero_dni, 1);
        }

        if($request->tipo_busqueda=='historia'){
            $result = Procedure::PacientesSeleccionarPorHistoriaClinicaDefinitiva($request->numero_historia);
        }

        if($request->tipo_busqueda=='nombres_apellidos'){

            $params = [
                0,
                $request->apellido_paterno?? '',
                $request->apellido_materno?? '',
                $request->primer_nombre?? '',
                $request->segundo_nombre?? '',
                '1',
                ''
            ];

            $result = Procedure::PacientesFiltrarTodosSoloHistoriasDefinit_rap(...$params);
        }

        if($request->tipo_busqueda=='sis'){
            // buscar api sis
        }

        return response()->json(['data' => $result]);
    }

    public function registrar(Request $request)
    {
        $mi_Opcion = sghOpciones::sghAgregar;
        $ml_TipoServicio = sghTipoServicio::sghEmergenciaConsultorios;

        $admisionHospDetalle = new AdmisionHospDetalle(
            $mi_Opcion,
            $ml_TipoServicio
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