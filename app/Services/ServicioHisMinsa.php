<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class ServicioHisMinsa
{

	public static function http($URL, $method, $trama)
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
			$data = $res->json();
			if($res->status()==200){
				return [
					'codigo' => $data['codigo'],
					'estado' => $data['data'][0]['estado'],
					'mensaje' => $data['data'][0]['mensaje'],
					'idCita' => $data['data'][0]['idCita'],
				];
			}else {
				return [
					'codigo' => $data['codigo'],
					'code' => $res->status(),
					'mensaje' => $data['data'] ?? 'Error ['.$res->status().']: \n'.$res->body(),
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

	public static function eliminarAtencion($trama)
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.ELIMINARATENCION');
			$res = self::http($URL, 'POST', $trama);
			$data = $res->json();
			if($res->status()==200){
				return [
					'codigo' => $data['codigo'],
					'estado' => $data['data'][0]['estado'],
					'mensaje' => $data['data'][0]['mensaje'],
					'idCita' => $data['data'][0]['idCita'],
				];
			}else {
				return [
					'codigo' => $data['codigo'],
					'code' => $res->status(),
					'mensaje' => $data['data'] ?? 'Error ['.$res->status().']: \n'.$res->body(),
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

	public static function listarPeriodos()
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.LISTARPERIODOS');
			$res = self::http($URL, 'GET',null);
			$data = $res->json();

			if($res->status()==200){
				return [
					'codigo' => $data['codigo'],
					'periodos' => $data['periodos'],
				];
			}else {
				return [
					'codigo' => $data['codigo'],
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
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

	public static function consultarPeriodo($fecha)
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.CONSULTARPERIODO');
			$res = self::http($URL.$fecha, 'GET',null);
			$data = $res->json();
			//dd($data);
			if($res->status()==200){
				return [
					'message' => $data['mensaje'],
				];
			}else {
				return [
					//'message' => $data['mensaje'],
					'message' => 'Error ['.$res->status().']: \n'.$res->body(),
				];
			}
		} catch (\Exception $e) {
			return [
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
		}
	}

	
}
