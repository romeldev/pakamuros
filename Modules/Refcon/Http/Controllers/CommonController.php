<?php

namespace Modules\Refcon\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Refcon\Models\Especialidad;
use Modules\Refcon\Models\MotivoReferencia;
use Modules\Refcon\Models\Profesion;
use Modules\Refcon\Models\TipoDocumento;
use Modules\Refcon\Models\TipoTransporte;
use App\Services\ServicioRefcon;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\Refcon\Models\CalificacionReferencia;
use Modules\Refcon\Models\Colegio;
use Modules\Refcon\Models\CondicionPacienteCon;
use Modules\Refcon\Models\CondicionPacienteRef;
use Modules\Refcon\Models\EstadoReferencia;
use Modules\Refcon\Models\EstadoSolicitud;
use Modules\Refcon\Models\Financiador;
use Modules\Refcon\Models\TipoDx;
use Modules\Refcon\Models\TipoRegistro;
use Modules\Refcon\Models\TipoSeguro;
use Modules\Refcon\Models\TipoSexo;
use Modules\Refcon\Models\UnidadTiempo;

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
        $estab = Establecimiento::find($request->IdEstab);

        $codigoEstab = $estab? $estab->Codigo: null;

        $data = [];
        if($codigoEstab){
            $data = (new ServicioRefcon())->fetchUpsByEstab($codigoEstab);
        }else {
            $data = [
                'success' => false,
                'message' => 'No se encontro el codigo de establecimiento',
                'code' => null,
                'data' => null
            ];
        }
        return response()->json($data);
    }

    public function getMetaReferenciaList()
    {
        $data['estados'] = EstadoSolicitud::get();
        return response()->json(['data' => $data]);
    }

    public function getMetaContrareferenciaList()
    {
        $data['estados'] = EstadoSolicitud::where('con', true)->get();
        return response()->json(['data' => $data]);
    }

    public function getMetaReferenciaForm()
    {
        $data['financiadores'] = Financiador::displaySelect();
        $data['tiposSeguro'] = TipoSeguro::displaySelect();
        $data['tiposDocumento'] = TipoDocumento::displaySelect();
        $data['especialidades'] = Especialidad::displaySelect();
        $data['motivosReferencia'] = MotivoReferencia::displaySelect();
        $data['calificacionesReferencia'] = CalificacionReferencia::displaySelect();
        $data['condicionesPacienteRef'] = CondicionPacienteRef::displaySelect();
        $data['condicionesPacienteCon'] = CondicionPacienteCon::displaySelect();
        $data['tiposTransporte'] = TipoTransporte::displaySelect();
        $data['profesiones'] = Profesion::with('Colegio')->get()->map(function($item){
            return [
                'value'  => $item->IdProfesion,
                'text'  => $item->Descripcion,
                'IdColegio'  => $item->IdColegio,
                'DescColegio' => $item->Colegio->Descripcion,
            ];
        });

        $data['tiposSexo'] = TipoSexo::displaySelect();

        $data['tiposRegistro'] = TipoRegistro::displaySelect();
        $data['unidadesTiempo'] = UnidadTiempo::displaySelect();
        $data['tiposDx'] = TipoDx::displaySelect();
        $data['colegios'] = Colegio::displaySelect();

        return response()->json(['data' => $data]);
    }

    public function getMetaConsultaReferenciaForm($request)
    {
        $data['tiposConsulta'] = [
            [ 'value' => 'consultaReferencia', 'text' => 'Consulta Referencia' ],
            [ 'value' => 'consultaReferenciaPaciente', 'text' => 'Consulta Referencia Paciente' ],
            // [ 'value' => 'estadoReferencia', 'text' => 'Estado Referencia' ],
        ];
        $data['tiposDocumento'] = TipoDocumento::displaySelect();
        return response()->json(['data' => $data]);
    }
}
