<?php

namespace Modules\Refcon\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Refcon\Models\Maestro\Especialidad;
use Modules\Refcon\Models\Maestro\Motivo;
use Modules\Refcon\Models\Maestro\Profesion;
use Modules\Refcon\Models\Maestro\Documento;
use Modules\Refcon\Models\Maestro\Transporte;
use Modules\Refcon\Models\Maestro\Calificacion;
use Modules\Refcon\Models\Maestro\Colegio;
use Modules\Refcon\Models\Maestro\Condicion;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Models\Maestro\Financiador;
use Modules\Refcon\Models\Maestro\TipoDx;
use Modules\Refcon\Models\Maestro\TipoRegistro;
use Modules\Refcon\Models\Maestro\Seguro;
use Modules\Refcon\Models\Maestro\Sexo;
use Modules\Refcon\Models\Maestro\Unidad;
use Modules\Refcon\Models\Solicitud;
use Modules\Refcon\Models\RecibirReferenciaPaciente;
use Modules\Refcon\Services\RefconServiceImpl;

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
        // $estab = Establecimiento::find($request->IdEstab);
        $codigoEstab = $request->CodigoIpress;
        $emergencia = ($request->TipoServicio == 2) ? true : false;
        $data = [];
        if($codigoEstab){
            $data = (new RefconServiceImpl())->listadoUpsByEstab($codigoEstab, $emergencia);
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
        $data['estados'] = Estado::get();
        return response()->json(['data' => $data]);
    }

    public function getMetaContrareferenciaList()
    {
        $data['estados'] = Estado::where('Tipo', 'like', '%C%')->get();
        return response()->json(['data' => $data]);
    }

    public function getMetaReferenciaForm()
    {
        $data['financiadores'] = Financiador::displaySelect();
        $data['seguros'] = Seguro::displaySelect();
        $data['documentos'] = Documento::displaySelect();
        $data['especialidades'] = Especialidad::displaySelect();
        $data['motivos'] = Motivo::displaySelect();
        $data['calificaciones'] = Calificacion::displaySelect();
        $data['condiciones'] = Condicion::displaySelect();
        $data['transportes'] = Transporte::displaySelect();
        $data['sexos'] = Sexo::displaySelect();
        $data['tiposRegistro'] = TipoRegistro::displaySelect();
        $data['unidades'] = Unidad::displaySelect();
        $data['tiposDx'] = TipoDx::displaySelect();
        $data['colegios'] = Colegio::displaySelect();
        $data['profesiones'] = Profesion::with('Colegio')->get()->map(function($item){
            return [
                'value'  => $item->Codigo,
                'text'  => $item->Descripcion,
            ];
        });
        $data['tiposServicio'] = Solicitud::tiposServicio();

        

        return response()->json(['data' => $data]);
    }

    public function getMetaConsultaReferenciaForm($request)
    {
        $data['tiposConsulta'] = [
            [ 'value' => 'consultaReferencia', 'text' => 'Consulta Referencia' ],
            [ 'value' => 'consultaReferenciaPaciente', 'text' => 'Consulta Referencia Paciente' ],
            // [ 'value' => 'estadoReferencia', 'text' => 'Estado Referencia' ],
        ];
        $data['tiposDocumento'] = Documento::get()->transform(function($item){
            return [
                'value' => (int) $item->Codigo,
                'text' => $item->Descripcion,
            ];
        });
        return response()->json(['data' => $data]);
    }

    public function getMetaRecibirCitaForm()
    {
        $data['documentos'] = Documento::displaySelect();
        $data['sexos'] = Sexo::displaySelect();
        $data['colegios'] = Colegio::displaySelect();
        $data['profesiones'] = Profesion::with('Colegio')->get()->map(function($item){
            return [
                'value'  => $item->Codigo,
                'text'  => $item->Descripcion,
            ];
        });
        return response()->json(['data' => $data]);
    }

    public function getMetaRecibirReferenciaPacienteForm()
    {
        $data['Condiciones'] = Condicion::where('Tipo','R')
                                            ->displaySelect();
        $data['OpcionesLlegoPaciente'] = RecibirReferenciaPaciente::opcionesLlegoPaciente();
        return response()->json($data);
    }
}
