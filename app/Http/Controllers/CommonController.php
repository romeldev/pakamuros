<?php

namespace App\Http\Controllers;

use App\Classes\SOAP\SOAPPost;
use App\Classes\SOAP\WS\Template;
use App\Http\Resources\PacienteResource;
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
        $persona->IdDepartamento = (int)$values[6];
        $persona->IdProvincia = (int)$values[7];
        $persona->IdDistrito = (int)$values[8];
        $persona->IdCentroPoblado = (int)$values[9];
        $persona->Pais = $values[11];
        $persona->Departamento = $values[12];
        $persona->Provincia = $values[13];
        $persona->Distrito = $values[14];
        $persona->CentroPoblado = $values[15];
        $persona->Direccion = $values[16];
        $persona->IdTipoSexo = (int)$values[17];
        $persona->FechaNacimiento = substr($values[18], 0, 4) . "-" . substr($values[18], 4, 2) . "-" . substr($values[18], 6, 2);
        $persona->Edad = Carbon::parse($persona->FechaNacimiento)->diffInYears(Carbon::now());
        return response()->json($persona);
    }
    private function searchDNIOLD(Request $request)
    {
        $dni = $request->dni;
        $data['dni'] = $dni;
        $curl = curl_init();
        $xml = (new Template())->xml('WSRENIEC_DNI', $data);

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'http://wsminsa.minsa.gob.pe/WSRENIEC_DNI/SerDNI.asmx',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $xml,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: text/xml; charset=utf-8',
                'SOAPAction: http://tempuri.org/GetReniec',
            ),
        ));

        if ($response = curl_exec($curl)) {
            $response = curl_exec($curl);
            $document = new DOMDocument();
            $document->loadXml($response);
            $strings = $document->getElementsByTagName("string");
            $values = [];
            foreach ($strings as $string) {
                array_push($values, $string->nodeValue);
            }
            if (count($values) == 0) throw new \Exception('LA BUSQUEDA NO DIO RESULTADOS');
            $persona = (object)[];
            $persona->ApellidoPaterno = $values[1];
            $persona->ApellidoMaterno = $values[2];
            $persona->Nombres = $values[3];
            $persona->IdDepartamento = (int)$values[6];
            $persona->IdProvincia = (int)$values[7];
            $persona->IdDistrito = (int)$values[8];
            $persona->IdCentroPoblado = (int)$values[9];
            $persona->Pais = $values[11];
            $persona->Departamento = $values[12];
            $persona->Provincia = $values[13];
            $persona->Distrito = $values[14];
            $persona->CentroPoblado = $values[15];
            $persona->Direccion = $values[16];
            $persona->IdTipoSexo = (int)$values[17];
            $persona->FechaNacimiento = substr($values[18], 0, 4) . "-" . substr($values[18], 4, 2) . "-" . substr($values[18], 6, 2);
            $persona->Edad = Carbon::parse($persona->FechaNacimiento)->diffInYears(Carbon::now());
            curl_close($curl);
            return response()->json($persona);
        } else {
            return response()->json('ERROR AL CONSULTAR DNI', 500);
        }
    }
}
