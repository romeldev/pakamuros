<?php

namespace Modules\Refcon\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Refcon\Models\CondicionPaciente;
use Modules\Refcon\Models\Especialidad;
use Modules\Refcon\Models\MotivoReferencia;
use Modules\Refcon\Models\Profesion;
use Modules\Refcon\Models\TipoDocumento;
use Modules\Refcon\Models\TipoTransporte;
use App\Services\ServicioRefon;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Refcon\Models\Aseguradora;
use Modules\Refcon\Models\TipoSeguro;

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

    public function getServiciosPorEstab($request)
    {
        $data = [];
        if($request->IdEstab){
            $data = (new ServicioRefon())->fetchUpsByEstab($request->IdEstab);
        }else {
            $data = [
                'success' => false,
                'message' => 'No se ha enviado el IdEstab',
                'code' => null,
                'data' => null
            ];
        }
        return response()->json($data);
    }

    public function getMetaReferenciaForm()
    {
        $data['aseguradoras'] = Aseguradora::displaySelect();
        $data['tiposSeguro'] = TipoSeguro::displaySelect();
        $data['tiposDocumento'] = TipoDocumento::displaySelect();
        $data['especialidades'] = Especialidad::displaySelect();
        $data['motivosReferencia'] = MotivoReferencia::displaySelect();
        $data['condicionesPaciente'] = CondicionPaciente::displaySelect();
        $data['tiposTransporte'] = TipoTransporte::displaySelect();
        $data['profesiones'] = Profesion::with('Colegio')->get()->map(function($item){
            return [
                'value'  => $item->IdProfesion,
                'text'  => $item->Descripcion,
                'IdColegio'  => $item->IdColegio,
                'DescColegio' => $item->Colegio->Descripcion,
            ];
        });

        $data['tiposSexo'] = [
            [ 'value' => 'M', 'text' => 'MASCULINO' ],
            [ 'value' => 'F', 'text' => 'FEMENINO' ],
        ];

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
