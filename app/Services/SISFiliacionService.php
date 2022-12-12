<?php

namespace App\Services;

use App\Classes\SOAP\SOAPPost;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

use Illuminate\Support\Facades\Http;

class SISFiliacionService {



    public static function consulta(int $opcion, array $params)
    {
        // TipoDocumento
        // NroDocumento
        // Disa
        // TipoFormato
        // NroContrato
        // Correlativo
        return (new SISFiliacionService())->consultaFiliacion($opcion, $params);
    }

    public function consultaFiliacion(int $opcion, array $params)
    {
        $USER = env('SIS_FILIACION_USER');
        $PASS = env('SIS_FILIACION_PASS');
        $DNI = env('SIS_FILIACION_DNI');

        $autorization = $this->getAutorization($USER, $PASS);

        $data = $this->getData($autorization, $DNI, $opcion, $params);

        return $data;
    }

    public function fetch($url, $data)
    {

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data,
            // CURLOPT_HTTPHEADER => array(
            //     'Content-Type: text/xml; charset=utf-8',
            //     "SOAPAction: http://sis.gob.pe/ConsultarAfiliadoFuaE",
            // ),
        ));

        $str_resp = curl_exec($curl);
        curl_close($curl);
        $str_resp = str_replace('soap:', '', $str_resp);
        $xml = simplexml_load_string($str_resp);
        return $xml;
    }

    public function getData($autorization, $dni, $opcion, $params=[])
    {
        $data = [
            'autorization' => $autorization,
            'dni' => $dni,
            'opcion' => $opcion,
            'params' => $params,
        ];

        $xml = view('emergencia::NewSisFiliacion', compact('data'))->render();

        $response = Http::post(env('FETCH_BRIDGE'), [
            'url' => 'http://app.sis.gob.pe/sisWSAFI/Service.asmx',
            'method' => 'POST',
            'body' => $xml,
            'headers' => [
                'content-type' => 'text/xml; charset=utf-8',
                "SOAPAction" => "http://sis.gob.pe/ConsultarAfiliadoFuaE",
            ]
        ]);

        // $response = $this->fetch(env('FETCH_BRIDGE'), [
        //     'url' => 'http://app.sis.gob.pe/sisWSAFI/Service.asmx',
        //     'method' => 'POST',
        //     'body' => $xml,
        //     'headers' => [
        //         'content-type' => 'text/xml; charset=utf-8',
        //         "SOAPAction" => "http://sis.gob.pe/ConsultarAfiliadoFuaE",
        //     ]
        // ]);
        // dd($response);

        $xml = json_decode($response->body());
        $xml = str_replace('soap:', '', $xml);
        $xml = simplexml_load_string($xml);

        $data = null;
        if($response->status()==200) {
            $data = (array) $xml->Body->ConsultarAfiliadoFuaEResponse->ConsultarAfiliadoFuaEResult?? null;
        }

        return $data;


        $parametros  = (object)[
            "autorization" => $autorization,
            "dni" => $dni,
            "opcion" => $opcion,
            "params" => $params,
        ];
        $url = "http://app.sis.gob.pe/sisWSAFI/Service.asmx";
        $action = 'http://sis.gob.pe/ConsultarAfiliadoFuaE';
        $sisSOAP = new SOAPPost($url,$action);
        $x = $sisSOAP->createXmlUnsigned('NewSisFiliacion',$parametros);
        $xml = $sisSOAP->send();
        // $json = json_encode($xml, true);
        // $array = json_decode($json, true);
        $respuesta = $xml->Body->ConsultarAfiliadoFuaEResponse->ConsultarAfiliadoFuaEResult?? null;

        dd($respuesta);


        // $data = $array['Body']['ConsultarAfiliadoFuaEResponse']['ConsultarAfiliadoFuaEResult']?? null;
        // return $data;

        if (count($respuesta) > 0) {
            $respuesta = utf8_encode($respuesta);

            dd($respuesta);

            $respuestaArray = explode('|', $respuesta);
            return ($respuestaArray[0] == "-1") ? null : $respuestaArray;
        } else {
            return null;
        }


        $data = [
            'autorization' => $autorization,
            'dni' => $dni,
            'opcion' => $opcion,
            'params' => $params
        ];

        // $xmlUnsigned = $this->buildData($autorization, $dni, $opcion, $params);
        $xmlUnsigned = view('emergencia::NewSisFiliacion', compact('data'))->render();

        $xml = $this->fetch('http://app.sis.gob.pe/sisWSAFI/Service.asmx', $xmlUnsigned);
        $json = json_encode($xml, true);

        // $client = new Client();
        // $headers = [
        //     'Content-Type' => 'text/xml; charset=utf-8',
        //     'SOAPAction' => 'http://sis.gob.pe/ConsultarAfiliadoFuaE',
        // ];
        // $body = $this->buildData($autorization, $dni, $opcion, $params);

        // $request = new Request('POST', 'http://app.sis.gob.pe/sisWSAFI/Service.asmx', $headers, $body);
        // // $res = $client->sendAsync($request)->wait();
        // $res = $client->sendAsync($request, ['timeout' => '45'])->wait(true);

        // $xml = str_replace('soap:', '', $res->getBody());
        // $xml = simplexml_load_string($xml);
        // $json = json_encode($xml);
        $array = json_decode($json, true);

        $data = $array['Body']['ConsultarAfiliadoFuaEResponse']['ConsultarAfiliadoFuaEResult']?? null;
        dd($data);
        return $data;
    }

    public function getAutorization($usuario, $clave)
    {
        $xml = $this->buildCredenciales($usuario, $clave);
        $response = Http::post(env('FETCH_BRIDGE'), [
            'url' => 'http://app.sis.gob.pe/sisWSAFI/Service.asmx',
            'method' => 'POST',
            'body' => $xml,
            'headers' => [
                'content-type' => 'text/xml; charset=utf-8',
                "SOAPAction" => "http://sis.gob.pe/GetSession",
            ]
        ]);

        $xml = json_decode($response->body());
        $xml = str_replace('soap:', '', $xml);
        $xml = simplexml_load_string($xml);

        $session = (string) $xml->Body->GetSessionResponse->GetSessionResult;

        return $session;


        dd($xml);

        $xml = str_replace('soap:', '', $response->body());
        $xml = simplexml_load_string($xml);
        $json = json_encode($xml);
        $array = json_decode($json,TRUE);

        dd($array);


        $client = new Client();
        $headers = [
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'http://sis.gob.pe/GetSession',
        ];
        $body = $this->buildCredenciales($usuario, $clave);

        $request = new Request('POST', 'http://app.sis.gob.pe/sisWSAFI/Service.asmx', $headers, $body);
        $res = $client->sendAsync($request)->wait();

        $xml = str_replace('soap:', '', $res->getBody());
        $xml = simplexml_load_string($xml);
        $json = json_encode($xml);
        $array = json_decode($json,TRUE);

        return $array['Body']['GetSessionResponse']['GetSessionResult'] ?? null;
    }

    public function buildData($autorization, $dni, $opcion, $params)
    {
        $config = "";

        foreach($params as $key => $value)
        {
            if(trim($value)!='') {
                $config .= "<str$key>$value</str$key>\n";
            }
        }
        // dd($config);

        $xml = '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
          <soap:Body>
            <ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
              <intOpcion>'.$opcion.'</intOpcion>
              <strAutorizacion>'.$autorization.'</strAutorizacion>
              <strDni>'.$dni.'</strDni>
              '.$config.'
            </ConsultarAfiliadoFuaE>
          </soap:Body>
        </soap:Envelope>';
        return $xml;

        return '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
          <soap:Body>
            <ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
              <intOpcion>'.$opcion.'</intOpcion>
              <strAutorizacion>'.$autorization.'</strAutorizacion>
              <strDni>'.$dni.'</strDni>
              <strTipoDocumento>1</strTipoDocumento>
              <strNroDocumento>44434903</strNroDocumento>

              <strDisa></strDisa>
              <strTipoFormato></strTipoFormato>
              <strNroContrato></strNroContrato>
              <strCorrelativo></strCorrelativo>
            </ConsultarAfiliadoFuaE>
          </soap:Body>
        </soap:Envelope>';
    }

    public function buildCredenciales($usuario, $clave)
    {
        return '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
        <soap:Body>
            <GetSession xmlns="http://sis.gob.pe/">
            <strUsuario>'.$usuario.'</strUsuario>
            <strClave>'.$clave.'</strClave>
            </GetSession>
        </soap:Body>
        </soap:Envelope>';
    }
}
