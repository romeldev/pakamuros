<?php

namespace App\Services;

use App\SIGH\Models\Common\Auditoria;
use Carbon\Carbon;

use Illuminate\Support\Facades\Http;
use Modules\Log\Models\ExternalApiStat;
use Modules\Log\Services\ServiceNotifier;

class ConsultaSis {

    public $usuario;
    public $clave;
    public $dni;
    public $url;

    public $pkCenterService;

    function __construct()
	{
		$this->usuario = param('CONSULTA_SIS.USUARIO');
		$this->clave = param('CONSULTA_SIS.CLAVE');
		$this->dni = param('CONSULTA_SIS.DNI');
		$this->url = param('CONSULTA_SIS.URL');
	}

    public function consultarSis($type, $document_type=null, $document_number=null, $disa=null, $format=null, $contract=null, $correlative=null)
    {
        $res = $this->pkCenterService->searchSis($type, $document_type, $document_number, $disa, $format, $contract, $correlative);

        if($res['success']){
            $data = $res['data'];
            $dataTmp = [
                'IdError' => "0",
                'Resultado' => $res['message'],
                'TipoDocumento' => $data['tipo_documento'],
                'NroDocumento' => $data['numero_documento'],
                'ApePaterno' => $data['apellido_paterno'],
                'ApeMaterno' => $data['apellido_materno'],
                'Nombres' => $data['nombres'],
                'FecAfiliacion' => $data['fecha_afiliacion'],
                'EESS' => $data['eess'],
                'DescEESS' => $data['eess_desc'],
                'EESSUbigeo' => $data['eess_ubigeo'],
                'DescEESSUbigeo' => $data['eess_ubigeo_desc'],
                'Regimen' => $data['regimen'],
                'TipoSeguro' => $data['tipo_seguro'],
                'DescTipoSeguro' => $data['tipo_seguro_desc'],
                'Contrato' => $data['contrato'],
                'FecCaducidad' => $data['fecha_caducidad'],
                'Estado' => $data['estado'],
                'Tabla' => $data['tabla'],
                'IdNumReg' => $data['registro_id'],
                'Genero' => $data['genero'],
                'FecNacimiento' => $data['fecha_nacimiento'],
                'IdUbigeo' => $data['ubigeo_id'],
                'Disa' => $data['disa'],
                'TipoFormato' => $data['tipo_formato'],
                'NroContrato' => $data['numero_contrato'],
                'Correlativo' => $data['correlativo'],
                'IdPlan' => $data['plan_id'],
                'IdGrupoPoblacional' => $data['grupo_poblacional_id'],
                'MsgConfidencial' => "Su consulta esta siendo registrada con su identificacion. \nRecuerde que usted es responsable por la confidencialidad de la informacion consultada, segun la Ley de Proteccion de Datos Personales.",
            ];


            if($dataTmp['FecAfiliacion']) {
                $dataTmp['FecAfiliacion'] = Carbon::createFromFormat('Y-m-d', $dataTmp['FecAfiliacion'])->format('Ymd');
            }

            if($dataTmp['FecCaducidad']) {
                $dataTmp['FecCaducidad'] = Carbon::createFromFormat('Y-m-d', $dataTmp['FecCaducidad'])->format('Ymd');
            }

            if($dataTmp['FecNacimiento']) {
                $dataTmp['FecNacimiento'] = Carbon::createFromFormat('Y-m-d', $dataTmp['FecNacimiento'])->format('Ymd');
            }

            $res['data'] = $dataTmp;
        }

        return $res;
    }

    public function consulta($opcion, $tipoDocumento=null, $nroDocumento=null, $disa=null, $tipoFormato=null, $nroContrato=null, $correlativo=null)
    {
        $serviceNotifier = new ServiceNotifier('CONSULTA_SIS');

        // return $this->consultarSis($opcion, $tipoDocumento, $nroDocumento, $disa, $tipoFormato, $nroContrato, $correlativo);
        // return $res;
        $res = [
            'success' => false,
            'message' => null,
            'data' => null,
        ];
        $sessionRes = $this->getSession();
		if($sessionRes['success']===false) {
            $serviceNotifier->notifyError("credenciales de autenticación incorrectas");
            return $sessionRes;
        }
		$session = $sessionRes['data']['session'];

        $body =
        '<?xml version="1.0" encoding="utf-8"?>
            <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema"
                xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
                <soap:Body>
                    <ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
                        <intOpcion>'.$opcion.'</intOpcion>
                        <strAutorizacion>'.$session.'x</strAutorizacion>
                        <strDni>'.$this->dni.'</strDni>
                        <strTipoDocumento>'.$tipoDocumento.'</strTipoDocumento>
                        <strNroDocumento>'.$nroDocumento.'</strNroDocumento>
                        <strDisa>'.$disa.'</strDisa>
                        <strTipoFormato>'.$tipoFormato.'</strTipoFormato>
                        <strNroContrato>'.$nroContrato.'</strNroContrato>
                        <strCorrelativo>'.$correlativo.'></strCorrelativo>
                    </ConsultarAfiliadoFuaE>
                </soap:Body>
        </soap:Envelope>';

        $headers = [
            'content-type' => 'text/xml; charset=utf-8',
            "SOAPAction" => "http://sis.gob.pe/ConsultarAfiliadoFuaE",
        ];


        try {
            $response = $this->fetch($this->url, $body, $headers);
            $httpCode = $response['status'];


            Auditoria::AgregarV(auth()->id(), Auditoria::CONSULTAR, 2, 'CONSULTA_SIS', NULL, deviceName(), $nroDocumento);

            if($httpCode===200){
                $xml = $response['data'];
                $xml = str_replace('soap:', '', $xml);
                $xml = simplexml_load_string($xml);

                $data = (array) $xml->Body->ConsultarAfiliadoFuaEResponse->ConsultarAfiliadoFuaEResult?? null;

                $dataCode = $data['IdError'] ?? '-1';
                $dataResult = $data['Resultado'] ?? 'SIN DATOS';

                if($dataCode==='0') {
                    $res['success'] = true;
                    $res['data'] = $data;
                    $res['message'] = $dataResult;
                }else {
                    $res['message'] = $dataResult;
                }

                // registrar el consulmo de la api (independientemente de si se encuentra o no el registro)
                $wasSuccessful = $dataCode === '0' ? true : false;

                $number = trim($nroDocumento)!=='' ? $nroDocumento : $tipoFormato.'-'.$nroContrato;

                ExternalApiStat::create([
                    'service_name' => 'sis',
                    'query_type' => 'search_affiliation',
                    'document_number' => $number,
                    'search_params' => [
                        'opcion' => $opcion,
                        'tipoDocumento' => $tipoDocumento,
                        'nroDocumento' => $nroDocumento,
                        'disa' => $disa,
                        'tipoFormato' => $tipoFormato,
                        'nroContrato' => $nroContrato,
                        'correlativo' => $correlativo,
                    ],
                    'was_successful' => $wasSuccessful,
                    'response_code' => $dataCode,
                    'error_message' => $wasSuccessful ? null : $dataResult,
                    'requested_at' => now(),
                ]);

                if($dataCode==='10') {
                    $serviceNotifier->notifyError("DNI autorizado no valido");
                }else {
                    $serviceNotifier->notifyRecovery();
                }
            }else {
				$res['message'] = "Error: HTTP_CODE ({$httpCode})";
                $serviceNotifier->notifyError("sin respuesta (HTTP_CODE: {$httpCode})");
            }
        } catch (\Exception $e) {
            // $serviceNotifier->notifyError("sin respuesta (CODE: {$e->getCode()})");
            $serviceNotifier->notifyError(substr($e->getMessage(), 0, 255));

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }


        return $res;
    }

    public function consultaDocumento($tipoDocumento, $nroDocumento)
	{
        return $this->consulta(1, $tipoDocumento, $nroDocumento, null, null, null, null);
	}

    public function consultaContrato($disa=null, $tipoFormato, $nroContrato, $correlativo=null)
	{
        return $this->consulta(2, null, null, $disa, $tipoFormato, $nroContrato, $correlativo);
	}

    public function getSession()
    {
        $res = [
            'success' => false,
            'message' => null,
            'data' => null,
        ];

        $body =
        '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
            <soap:Body>
                <GetSession xmlns="http://sis.gob.pe/">
                <strUsuario>'.$this->usuario.'</strUsuario>
                <strClave>'.$this->clave.'</strClave>
                </GetSession>
            </soap:Body>
        </soap:Envelope>';

        $headers = [
            'content-type' => 'text/xml; charset=utf-8',
            "SOAPAction" => "http://sis.gob.pe/GetSession",
        ];

        try {
            $response = $this->fetch($this->url, $body, $headers);
            $httpCode = $response['status'];

			if($httpCode==200){
				$body = $response['data'];
				$xml = str_replace('soap:', '', $body);
            	$xml = simplexml_load_string($xml);

				$session = (string) $xml->Body->GetSessionResponse->GetSessionResult;

				if($session==='USUARIO INVALIDO' || $session==='CLAVE INCORRECTA') {
				    $res['message'] = "Error: {$session}";
				}else {
                    $res['success'] = true;
                    $res['message'] = 'Datos encontrados';
                    $res['data'] = [
                        'session' => $session,
                    ];
				}
			}else {
		        $res['message'] = "HTTP Error: {$httpCode})";
			}
        } catch (\Exception $e) {
			$res['message'] = 'Exception: (code:'.$e->getCode().') '.$e->getMessage();
        }

        return $res;
    }

    public function fetch($url, $content, $headers)
    {
        if(config('app.consulta_sis_with_bridge')==false) {
            $response = Http::withHeaders($headers)
            ->withBody($content, 'text/xml; charset=utf-8')
            ->post($url);

            return [
                'status' => $response->status(),
                'data' => $response->body(),
            ];
        }else {
            $response = Http::withHeaders([
                'User-Agent' => getUserAgent(),
            ])->post(config('sis.bridge'), [
                'url' => $url,
                'method' => 'POST',
                'body' => $content,
                'headers' => $headers
            ]);

            return [
                'status' => $response->status(),
                'data' => $response->json(),
            ];
        }
    }
}
