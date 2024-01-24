<?php

namespace Modules\Referencia\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Referencia\Models\CondicionPaciente;
use Modules\Referencia\Models\Especialidad;
use Modules\Referencia\Models\MotivoReferencia;
use Modules\Referencia\Models\Profesion;
use Modules\Referencia\Models\TipoDocumento;
use Modules\Referencia\Models\TipoTransporte;

class CommonController extends Controller
{
    public function index(Request $request)
    {
        $func = $request->service;
        try {
            return $this->$func($request);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getMetaReferenciaForm()
    {
        $data['tiposDocumento'] = TipoDocumento::displaySelect();
        $data['especialidades'] = Especialidad::displaySelect();
        $data['motivosReferencia'] = MotivoReferencia::displaySelect();
        $data['condicionesPaciente'] = CondicionPaciente::displaySelect();
        $data['tiposTransporte'] = TipoTransporte::displaySelect();
        $data['profesiones'] = Profesion::displaySelect();

        return response()->json(['data' => $data]);
    }

    public function getMetaConsultaReferenciaForm($request)
    {
        $data['tiposConsulta'] = [
            [ 'value' => 'consultaReferenciaPaciente', 'text' => 'Consulta Referencia Paciente' ],
            [ 'value' => 'consultaReferencia', 'text' => 'Consulta Referencia' ],
            [ 'value' => 'estadoReferencia', 'text' => 'Estado Referencia' ],
        ];

        $data['tiposDocumento'] = [
            [
                "value" => 1,
                "text" => "DNI"
            ],
            [
                "value" => 2,
                "text" => "CE"
            ],
            [
                "value" => 3,
                "text" => "PASS"
            ],
            [
                "value" => 4,
                "text" => "DIE"
            ]
        ];

        return response()->json(['data' => $data]);
    }
}
