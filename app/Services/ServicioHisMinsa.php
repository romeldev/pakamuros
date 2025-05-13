<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class ServicioHisMinsa
{

	private static function http($URL, $method, $trama)
	{	
		return Http::withHeaders([
			'Content-Type' => 'application/json',
			'username' => Parametro::findKey('HISMINSA.USERNAME'),//'usr_00004210',
			'ipclient' => Parametro::findKey('HISMINSA.IPCLIENT'), //'190.119.93.164'
		])->{$method}($URL, $trama);
	}

	public static function registrarAtencion($trama)
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.REGISTRARATENCION');
			$res = self::http($URL, 'POST', $trama);

			if($res->status()==200){
				$success = $res['codigo'] == '0000';
				return [
					'success' => $success,
					'code' => $res['codigo'],
					'message' => $res['data'][0]['mensaje'] ?? self::getMessageCode($res['codigo']),
					'res' => $res->json(),
				];
			}else {
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
					'res' => $res->json(),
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

	public static function eliminarAtencion($trama)
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.ELIMINARATENCION');
			$res = self::http($URL, 'POST', $trama);
			if($res->status()==200){
				$success = $res['codigo'] == '0000';
				return [
					'success' => $success,
					'code' => $res['codigo'],
					'message' => $res['data'][0]['mensaje'],
					'res' => $res->json(),
				];
			}else {
				return [
					'success' => false,
					'code' => $res->status(),
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
					'res' => $res->json(),
				];
			}
		} catch (\Exception $e) {
			return [
				'success' => true,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	public static function listarPeriodos()
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.LISTARPERIODOS');
			$res = self::http($URL, 'GET',null);
			$data = $res->json();

			if($res->status()==200){
				$success = $res['codigo'] == '0000';
				return [
					'success' => $success,
					'code' => $data['codigo'],
					'periodos' => $data['periodos'],
				];
			}else {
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

	public static function consultarPeriodo($fecha)
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.CONSULTARPERIODO');
			$res = self::http($URL.$fecha, 'GET',null);
			$data = $res->json();

			if($res->status()==200){
				$success = $data['mensaje'] == '1';
				return [
					'success' => $success,
					'message' => $success ? 'Periodo habilitado' : 'Periodo no se encuentra habilitado',
				];
			}else {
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

	private static function getMessageCode($code){

		$message = [
			'0000' => 'Procesado satisfactoriamente',
			'6001' => 'Existen datos que no cumplen con las reglas de validación inmediatas',
			'9000' => 'Error genérico',
		];
		return $message[$code];

	}

	
}
