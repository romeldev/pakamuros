<?php

namespace App\Services;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class ServicioMigrations
{

	public static function http($method, $documento)
	{	
		$IPCLIENT		= Parametro::findKey('MIGRACIONES.IP');
		$USERNAME 		= Parametro::findKey('MIGRACIONES.USERNAME');
		$PASSWORD		= Parametro::findKey('MIGRACIONES.PASSWORD');
		$NIVELACCESO 	= Parametro::findKey('MIGRACIONES.NIVELACCESO');
		$URL			= Parametro::findKey('MIGRACIONES.URL');

		$data = [
			"PIDE" => [
				"username" =>  $USERNAME,
				"password" => $PASSWORD,
				"ip" => $IPCLIENT,
				"nivelacceso" => $NIVELACCESO,
				"docconsulta" => $documento
			]
		];

		return Http::withHeaders([
			'Content-Type' => 'application/json',
		])->{$method}($URL, $data);
	}

	public static function consultarDocumento($documento)
	{
		try {
			$res = self::http('POST', $documento);
			//Auditoria::Agregar(auth()->id(), Auditoria::CONSULTAR, $documento, 'CONSULTA_CARNET', deviceName());
			Auditoria::AgregarV(auth()->id(), Auditoria::CONSULTAR, 1, 'CONSULTA_CARNET',null, deviceName(),$documento);
			if($res->status()==200){
				$data = $res->json();
				$codigo = $data['codRespuesta'];
				$message = $data['desRespuesta'];
				unset($data['codRespuesta'], $data['desRespuesta']);
				return [
					'success' => $codigo==='0000',
					'code' => $codigo,
					'message' => $message,
					'data' => $data,
				];
			}else{
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}

		} catch (\Exception $e) {
			return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	
}
