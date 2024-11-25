<?php

namespace App\Services;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class ServicioHisMinsa
{

	public static function http($method, $trama)
	{	
		$URL = 'http://dpidesalud.minsa.gob.pe:18080/mcs-sihce-hisminsa/integracion/v1.0/paquete/actualizar';//Parametro::findKey('MIGRACIONES.URL');

		return Http::withHeaders([
			'Content-Type' => 'application/json',
		])->{$method}($URL, $trama);
	}

	public static function enviarTrama($trama)
	{
		try {
			$res = self::http('POST', $trama);
			$data = $res->json();
			if($res->status()==200){
				return [
					'estado' => $data['estado'],
					//'estado' => $data['estado'],
					'descripcion' => $data['descripcion'],
					'idCita' => $data['idCita'],
				];
			}else {
				return [
					'estado' => $data['estado'],
					//'estado' => $data['estado'],
					//'descripcion' => $data['descripcion'],
					'code' => $res->status(),
					'message' => $data['descripcion'] ?? 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}
		} catch (\Exception $e) {
			return [
				'estado' => 'ERROR',
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	
}
