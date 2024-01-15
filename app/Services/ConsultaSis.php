<?php

namespace App\Services;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\Request as GuzzleRequest;

class ConsultaSis
{
	protected $usuario;

	protected $clave;

	protected $dni;

	function __construct()
	{
		$this->usuario = param('CONSULTA_SIS.USUARIO');
		$this->clave = param('CONSULTA_SIS.CLAVE');
		$this->dni = param('CONSULTA_SIS.DNI');
	}

	public function getSession()
    {
        try {
            $client = new GuzzleClient();

			$headers = [
				'Content-Type' => 'text/xml; charset=utf-8',
				'SOAPAction' => 'http://sis.gob.pe/GetSession'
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

			$request = new GuzzleRequest('POST', 'http://app.sis.gob.pe/sisWSAFI/Service.asmx', $headers, $body);
			$res = $client->sendAsync($request)->wait();

			$code = $res->getStatusCode();
			
			if($code==200){
				$body = (string) $res->getBody();
				$xml = str_replace('soap:', '', $body);
            	$xml = simplexml_load_string($xml);
				$session = (string) $xml->Body->GetSessionResponse->GetSessionResult;

				if($session==='USUARIO INVALIDO' || $session==='CLAVE INCORRECTA') {
					return [
						'success' => false,
						'message' => "Error: {$session}",
					];
				}else {
					return [
						'success' => true,
						'data' => [
							'session' => $session,
						]
					];
				}
			}else {
				return [
					'success' => false,
					'message' => "Error: (code:{$code})",
				];
			}
        } catch (\Exception $e) {
			return [
				'success' => false,
				'message' => 'Exception: (code:'.$e->getCode().') '.$e->getMessage()
			];
        }
    }

	public function consultaDocumento($tipoDocumento, $nroDocumento)
	{
		$dataSession = $this->getSession();
		if($dataSession['success']===false) return $dataSession;
		$session = $dataSession['data']['session'];

		try {
            $client = new GuzzleClient();

			$headers = [
				'Content-Type' => 'text/xml; charset=utf-8',
				'SOAPAction' => 'http://sis.gob.pe/ConsultarAfiliadoFuaE'
			];

			$body =
			'<?xml version="1.0" encoding="utf-8"?>
			<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema"
				xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
				<soap:Body>
					<ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
						<intOpcion>1</intOpcion>
						<strAutorizacion>'.$session.'</strAutorizacion>
						<strDni>'.$this->dni.'</strDni>
						<strTipoDocumento>'.$tipoDocumento.'</strTipoDocumento>
						<strNroDocumento>'.$nroDocumento.'</strNroDocumento>
					</ConsultarAfiliadoFuaE>
				</soap:Body>
			</soap:Envelope>';

			// $request = new GuzzleRequest('POST', 'http://app.sis.gob.pe/sisWSAFI/Service.asmx', $headers, $body);
			$request = new GuzzleRequest('POST', 'http://192.168.27.41:5007', $headers, $body);

			$res = $client->sendAsync($request)->wait();

			$code = $res->getStatusCode();

			if($code==200){
				$body = (string) $res->getBody();
				$xml = str_replace('soap:', '', $body);
            	$xml = simplexml_load_string($xml);

                $data = (array) $xml->Body->ConsultarAfiliadoFuaEResponse->ConsultarAfiliadoFuaEResult?? null;

				if($data['IdError']==='0') {
					return [
						'success' => true,
						'data' => $data,
					];
				}else {
					return [
						'success' => false,
						'message' => "Error: (IdError: {$data['IdError']}) {$data['Resultado']}",
					];
				}
			}else {
				return [
					'success' => false,
					'message' => "Error: (code:{$code})",
				];
			}
        } catch (\Exception $e) {
			return [
				'success' => false,
				'message' => 'Exception: (code:'.$e->getCode().') '.$e->getMessage()
			];
        }
	}

	public function consultaContrato($disa, $tipoFormato, $nroContrato, $correlativo)
	{
		$dataSession = $this->getSession();
		if($dataSession['success']===false) return $dataSession;
		$session = $dataSession['data']['session'];

		try {
            $client = new GuzzleClient();

			$headers = [
				'Content-Type' => 'text/xml; charset=utf-8',
				'SOAPAction' => 'http://sis.gob.pe/ConsultarAfiliadoFuaE'
			];

			$body =
			'<?xml version="1.0" encoding="utf-8"?>
			<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema"
				xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
				<soap:Body>
					<ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
						<intOpcion>2</intOpcion>
						<strAutorizacion>'.$session.'</strAutorizacion>
						<strDni>'.$this->dni.'</strDni>
						<strDisa>'.$disa.'</strDisa>
						<strTipoFormato>'.$tipoFormato.'</strTipoFormato>
						<strNroContrato>'.$nroContrato.'</strNroContrato>
						<strCorrelativo'.$correlativo.'></strCorrelativo>
					</ConsultarAfiliadoFuaE>
				</soap:Body>
			</soap:Envelope>';

			$request = new GuzzleRequest('POST', 'http://app.sis.gob.pe/sisWSAFI/Service.asmx', $headers, $body);
			$res = $client->sendAsync($request)->wait();

			$code = $res->getStatusCode();

			if($code==200){
				$body = (string) $res->getBody();
				$xml = str_replace('soap:', '', $body);
            	$xml = simplexml_load_string($xml);

                $data = (array) $xml->Body->ConsultarAfiliadoFuaEResponse->ConsultarAfiliadoFuaEResult?? null;

				if($data['IdError']==='0') {
					return [
						'success' => true,
						'data' => $data,
					];
				}else {
					return [
						'success' => false,
						'message' => "Error: (IdError: {$data['IdError']}) {$data['Resultado']}",
					];
				}
			}else {
				return [
					'success' => false,
					'message' => "Error: (code:{$code})",
				];
			}
        } catch (\Exception $e) {
			return [
				'success' => false,
				'message' => 'Exception: (code:'.$e->getCode().') '.$e->getMessage()
			];
        }
	}
}
