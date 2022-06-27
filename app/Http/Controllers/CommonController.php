<?php

namespace App\Http\Controllers;

use App\Classes\SOAP\SOAPPost;
use App\Classes\SOAP\WS\Template;
use App\Http\Resources\PacienteResource;
use App\Models\Admision\CentroPoblado;
use App\Models\Admision\Departamento;
use App\Models\Admision\Distrito;
use App\Models\Admision\Pais;
use App\Models\Admision\Provincia;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use App\Models\Auditoria;
use App\Models\Paciente;
use App\Models\TipoSexo;
use Carbon\Carbon;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Models\TiposDonante;
use SimpleXMLElement;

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

    private function getMetaCRUDDonacion(Request $request)
    {
        $meta['estados_civil'] = TipoEstadoCivil::DisplaySelect();
        $meta['sexos'] = TipoSexo::DisplaySelect();
        $meta['ocupaciones'] = TipoOcupacion::DisplaySelect();
        $meta['tipos_donante'] = TiposDonante::DisplaySelect();
        return response()->json($meta);
    }
    private function getPacientes(Request $request)
    {
        $paramBusqueda = $request->parametro;

        $pacienteQuery = Paciente::query();
        switch ($request->tipo) {
            case 'ApeNom':
                $pacienteQuery->LikeFullName($paramBusqueda);
                break;
            case 'NroHistoriaClinica':
                $pacienteQuery->where('NroHistoriaClinica', $paramBusqueda);
                break;
            case 'IdPaciente':
                $pacienteQuery->where('IdPaciente', $paramBusqueda);
                break;
            default:
                $pacienteQuery->whereRaw("upper(" . $request->tipo . ") like upper('%'+'" . $paramBusqueda . "' + '%')");
                break;
        }

        $meta = isset($request->per_page) ? $pacienteQuery->paginate($request->per_page) : $pacienteQuery->get();
        return PacienteResource::collection($meta);
    }
    private function getMetaSeries()
    {
        $meta['series'] = TipoEstadoCivil::DisplaySelect();
        return response()->json($meta);
    }
    private function printLog(Request $request)
    {
        $table = $request->table;
        $action = $request->action;
        $idref = $request->idref;
        $detail = $request->detail;
        Auditoria::Registrar(auth()->user()->IdEmpleado, $table, $action, $idref,  $detail);
        return response()->json("Registrado exitosamente");
    }

    private function searchDNI(Request $request)
    {
        $dni = $request->dni;
        $data['dni'] = $dni;

        $url = 'http://wsminsa.minsa.gob.pe/WSRENIEC_DNI/SerDNI.asmx';
        $action = 'http://tempuri.org/GetReniec';
        $soap = new SOAPPost($url, $action);
        $soap->createXmlUnsigned('WSRENIEC_DNI', $data);
        $xml = $soap->send();
        $values = (array)$xml->Body->GetReniecResponse->GetReniecResult->string;
        $persona = (object)[];
        $persona->ApellidoPaterno = $values[1];
        $persona->ApellidoMaterno = $values[2];
        $persona->Nombres = $values[3];
        $idReinec = (int)$values[6];
        $persona->IdDepartamento = $idReinec;
        $persona->IdDepartamentoDomicilio = needle(Departamento::findByIdReniec($persona->IdDepartamento))->IdDepartamento;
        $persona->IdPaisDomicilio = $persona->IdDepartamentoDomicilio ? 166 : null;
        $idReinec .= $values[7];
        $persona->IdProvincia = $idReinec;
        $persona->IdProvinciaDomicilio = needle(Provincia::findByIdReniec($idReinec))->IdProvincia;
        $idReinec .= $values[8];
        $persona->IdDistrito = $idReinec;
        $persona->IdDistritoDomicilio = needle(Distrito::findByIdReniec($idReinec))->IdDistrito;
        $persona->IdCentroPoblado = $values[9];
        $persona->Pais = $values[11];
        $persona->Departamento = $values[12];
        $persona->Provincia = $values[13];
        $persona->Distrito = $values[14];
        $persona->CentroPoblado = $values[15];
        $persona->DireccionDomicilio = $values[16];
        $persona->IdTipoSexo = (int)$values[17];
        $persona->FechaNacimiento = substr($values[18], 0, 4) . "-" . substr($values[18], 4, 2) . "-" . substr($values[18], 6, 2);
        $persona->Edad = Carbon::parse($persona->FechaNacimiento)->diffInYears(Carbon::now());
        return response()->json($persona);
    }

    private function getProvincias($request)
    {
        $meta = Provincia::where('IdDepartamento', $request->IdDepartamento)->DisplaySelect();
        return response()->json($meta);
    }

    private function getDistritos($request)
    {
        $meta = Distrito::where('IdProvincia', $request->IdProvincia)->DisplaySelect();
        return response()->json($meta);
    }

    private function getCentrosPoblados($request)
    {
        $meta = CentroPoblado::where('IdDistrito', $request->IdDistrito)->DisplaySelect();
        return response()->json($meta);
    }
}
