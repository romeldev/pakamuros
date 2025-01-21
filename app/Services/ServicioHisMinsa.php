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
		])->{$method}($URL, $trama);
	}

	public static function actualizarPaquete($trama)
	{
		try {
			$URL  = Parametro::findKey('HISMINSA.ACTUALIZARPAQUETE');
			$res = self::http($URL, 'POST', $trama);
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
