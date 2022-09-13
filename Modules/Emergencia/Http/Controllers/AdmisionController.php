<?php

namespace Modules\Emergencia\Http\Controllers;

use App\Services\Procedure;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AdmisionController extends Controller
{
    public function metaIngreso()
    {
        $data = [
            ''
        ];
        return response()->json(['data' => $data]);
    }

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
            $result = Procedure::PacientesFiltrarTodosSoloHistoriasDefinit_rap(
                0,
                $request->apellido_paterno,
                $request->apellido_materno,
                $request->primer_nombre,
                $request->segundo_nombre,
                '1',
                ''
            );
        }

        if($request->tipo_busqueda=='sis'){
            // buscar api sis
        }

        return response()->json(['data' => $result]);
    }
}
