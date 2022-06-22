<?php

namespace App\Http\Controllers;

use App\Http\Resources\PacienteResource;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use App\Models\Auditoria;
use App\Models\Paciente;
use App\Models\TipoSexo;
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
        $curl = curl_init();
        $xml = '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
          <soap:Body>
            <GetReniec xmlns="http://tempuri.org/">
              <strDNIAuto>47525803</strDNIAuto>
              <strDNICon>74436568</strDNICon>
            </GetReniec>
          </soap:Body>
        </soap:Envelope>';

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
            curl_close($curl);
            return response()->json($values);
        }else{
            return response()->json('ERROR AL CONSULTAR DNI',500);
        }

    }
}
