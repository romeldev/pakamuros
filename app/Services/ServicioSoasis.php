<?php

namespace App\Services;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Illuminate\Support\Facades\Http;

class ServicioSoasis
{
	protected $webservice;
	protected $canal;
	protected $usuario;
	protected $autorizacion;
	protected $passwordZip;

	function __construct()
	{
		$this->webservice = param('SOASIS.WEBSERVICE');
		$this->canal = param('SOASIS.CANAL');
		$this->usuario = param('SOASIS.USUARIO');
		$this->autorizacion = param('SOASIS.AUTORIZACION');
		$this->passwordZip = param('SOASIS.PASSWORD_ZIP');
	}

	public function consultaPaquete($nombrePaquete)
    {
		$body = '
		<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:v2="http://sis.gob.pe/esb/negocio/registroFuaBatch/v2/">
			<soapenv:Header>
			<v2:requestHeader>
				<v2:canal>'.$this->canal.'</v2:canal>
				<v2:usuario>'.$this->usuario.'</v2:usuario>
				<v2:autorizacion>'.$this->autorizacion.'</v2:autorizacion>
			</v2:requestHeader>
			</soapenv:Header>
			<soapenv:Body>
			<v2:consultarPaqueteRequest>
				<v2:paqueteNombre>'.$nombrePaquete.'</v2:paqueteNombre>
			</v2:consultarPaqueteRequest>
			</soapenv:Body>
		</soapenv:Envelope>';

        $url = $this->webservice;
        $url = urlIp($url);

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'content-type' => 'text/xml; charset=utf-8',
                'User-Agent' => getUserAgent(),
            ])->withBody(
                $body, 'text/xml'
            )->post($url);


            if($response->status()==200){
                $xmlResponse = str_replace('soap:', '', $response->body());
                $xmlObject = simplexml_load_string($xmlResponse);
                $json = json_encode($xmlObject);
                $response = json_decode($json, true);

                $data = $response['Body']['consultarPaqueteResponse']?? null;
                $res = [
                    'status' => true,
                    'message' => 'Paquete consultado!',
					'data' => $data,
                ];
            }else {
                $res = [
                    'status' => false,
                    'message' => "Error: Codigo HTTP {$response->status()}",
                ];
            }
        } catch (\Exception $e) {
            $res = [
                'status' => false,
                'message' => "Exception: {$e->getMessage()}",
            ];
        }
        return $res;
    }

	public function registraPaquete($nombrePaquete, $contents)
    {
		$body = '
		<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:v2="http://sis.gob.pe/esb/negocio/registroFuaBatch/v2/">
			<soapenv:Header>
				<v2:requestHeader>
					<v2:canal>'.$this->canal.'</v2:canal>
					<v2:usuario>'.$this->usuario.'</v2:usuario>
					<v2:autorizacion>'.$this->autorizacion.'</v2:autorizacion>
				</v2:requestHeader>
			</soapenv:Header>
			<soapenv:Body>
				<v2:registrarFuaRequest>
					<v2:nombreZip>'.$nombrePaquete.'</v2:nombreZip>
					<v2:dataZip>'.$contents.'</v2:dataZip>
				</v2:registrarFuaRequest>
			</soapenv:Body>
		</soapenv:Envelope>';

        $url = $this->webservice;
        $url = urlIp($url);

        try {
            $response = Http::withoutVerifying()->withHeaders([
                'content-type' => 'text/xml; charset=utf-8',
                'User-Agent' => getUserAgent(),
            ])->withBody(
                $body, 'text/xml'
            )->post($url);


            if($response->status()==200){
                $xmlResponse = str_replace('soap:', '', $response->body());

                $xmlObject = simplexml_load_string($xmlResponse);
                $json = json_encode($xmlObject);
                $response = json_decode($json, true);
                $data = $response['Body']['registrarFuaResponse']?? null;

                $enviado = $data['codigo']==0;
                $res = [
                    'status' => $enviado,
                    'message' => $enviado? 'Paquete enviado!': $data['respuesta'],
					'data' => $data,
                ];
            }else {
                $res = [
                    'status' => false,
                    'message' => "Error: Codigo HTTP {$response->status()}",
                ];
            }
        } catch (\Exception $e) {
            $res = [
                'status' => false,
                'message' => "Exception: {$e->getMessage()}",
            ];
        }
        return $res;
    }
}
