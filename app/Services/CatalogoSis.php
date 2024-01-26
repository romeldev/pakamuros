<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CatalogoSis
{
	protected $url;

	protected $usuario;

	protected $clave;

	function __construct()
	{
		$this->usuario = param('CONSULTA_SIS.USUARIO');
		$this->clave = param('CONSULTA_SIS.CLAVE');
		// $this->url = param('SOASIS.WEBSERVICE');
		$this->url = "https://ws01.sis.gob.pe/cxf/rest/v1/catalogo/";
		$this->url = urlIp($this->url);
	}

	public function fetch($slug="")
	{
		try {
			$res = Http::withoutVerifying()
			->withBasicAuth($this->usuario, $this->clave)
			->get($this->url.''.$slug);
			
			if($res->status()==200){
				return [
					'success' => true,
					'message' => 'Consulta exitosa',
					'data' => $res->json()
				];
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
