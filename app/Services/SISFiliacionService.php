<?php

namespace App\Services;

use App\SIGH\SIGHCommon\SisFiliacion;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

class SISFiliacionService {

    public static function registraActualiza($data): SisFiliacion
    {
        $sisFiliacion = SisFiliacion::find($data['IdNumReg'])?? new SisFiliacion();

        $sisFiliacion->idSiasis = $data['IdNumReg'];
        $sisFiliacion->Codigo = $data['Tabla'];
        $sisFiliacion->AfiliacionDisa = $data['Disa'];
        $sisFiliacion->AfiliacionTipoFormato = $data['TipoFormato'];
        $sisFiliacion->AfiliacionNroFormato = $data['NroContrato'];
        // $sisFiliacion->AfiliacionNroIntegrante = null;
        // $sisFiliacion->DocumentoTipo = $data['TipoDocumento'];
        // $sisFiliacion->CodigoEstablAdscripcion = $data['EESS'];
        // $sisFiliacion->AfiliacionFecha = Carbon::createFromFormat('Ymd', $data['FecAfiliacion'])->format('d-m-Y');    // 20211213
        $sisFiliacion->Paterno = $data['ApePaterno'];
        $sisFiliacion->Materno = $data['ApeMaterno'];
        $sisFiliacion->Pnombre = $data['Nombres'];
        // $sisFiliacion->Onombres = null;
        // $sisFiliacion->Genero = $data['Genero'];
        // $sisFiliacion->Fnacimiento = Carbon::createFromFormat('Ymd', $data['FecNacimiento'])->format('d-m-Y');     // 19950815
        // $sisFiliacion->IdDistritoDomicilio = $data['IdUbigeo'];
        // $sisFiliacion->Estado = $data['Estado'];
        // $sisFiliacion->Fbaja = null;
        // $sisFiliacion->DocumentoNumero = $data['NroDocumento'];
        // $sisFiliacion->MotivoBaja = null;
        // $sisFiliacion->FbajaOK = null;
        // $sisFiliacion->canal = null;
        $sisFiliacion->save();
        dd($sisFiliacion->toArray());



        return $sisFiliacion;
        // "IdError" => "0"
        // "Resultado" => "DATOS EXITOSOS"
        // __"TipoDocumento" => "1"
        // __"NroDocumento" => "72918104"
        // __"ApePaterno" => "DIAZ"
        // __"ApeMaterno" => "RAMOS"
        // __"Nombres" => "ROMEL HAMMERLIN"
        // __"FecAfiliacion" => "20211213"
        // __"EESS" => "00004210"
        // "DescEESS" => "GRAL. JAEN"
        // "EESSUbigeo" => "060801"
        // "DescEESSUbigeo" => "Dpto: CAJAMARCA - Prov: JAÉN - Dist: JAÉN"
        // "Regimen" => "1"
        // "TipoSeguro" => "05"
        // "DescTipoSeguro" => "SUBSIDIADO (SIS PARA TODOS)"
        // "Contrato" => "2-72918104"
        // "FecCaducidad" => []
        // __"Estado" => "ACTIVO"
        // __"Tabla" => "7"
        // __"IdNumReg" => "17249406"
        // __"Genero" => "1"
        // __"FecNacimiento" => "19950815"
        // __"IdUbigeo" => "060801"
        // __"Disa" => "160"
        // __"TipoFormato" => "2"
        // "NroContrato" => "72918104"
        // "Correlativo" => []
        // "IdPlan" => "3"
        // "IdGrupoPoblacional" => "60"
        // "MsgConfidencial" => """
        //     Su consulta esta siendo registrada con su identificacion.
        //             Recuerde que usted es responsable por la confidencialidad de la informacion consultada, segun la Ley de Proteccion de Datos Personales.
        //     """
    }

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
        $res = $client->sendAsync($request)->wait();

        $xml = str_replace('soap:', '', $res->getBody());
        $xml = simplexml_load_string($xml);
        $json = json_encode($xml);
        $array = json_decode($json,TRUE);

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
