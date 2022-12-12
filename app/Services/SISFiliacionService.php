<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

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

    public function getData($autorization, $dni, $opcion, $params=[])
    {

        $client = new Client();
        $headers = [
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'http://sis.gob.pe/ConsultarAfiliadoFuaE',
        ];
        $body = $this->buildData($autorization, $dni, $opcion, $params);

        $request = new Request('POST', 'http://app.sis.gob.pe/sisWSAFI/Service.asmx', $headers, $body);
        // $res = $client->sendAsync($request)->wait();
        $res = $client->sendAsync($request, ['timeout' => '45'])->wait(true);


        $xml = str_replace('soap:', '', $res->getBody());
        $xml = simplexml_load_string($xml);
        $json = json_encode($xml);
        $array = json_decode($json,TRUE);

        dd([
            'xml' => $xml,
            'json' => $json,
            'array' => $array,
        ]);

        $data = $array['Body']['ConsultarAfiliadoFuaEResponse']['ConsultarAfiliadoFuaEResult']?? null;
        // dd($data);
        return $data;
    }

    public function getAutorization($usuario, $clave)
    {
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
