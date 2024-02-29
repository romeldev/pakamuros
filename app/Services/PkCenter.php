<?php

namespace App\Services;

use App\SIGH\Models\Common\Auditoria;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Modules\Common\Models\Parametro;
use Illuminate\Support\Facades\Http;

class PkCenter
{
	protected $url;

	protected $token;

	function __construct()
	{
		$this->url = param('PKCENTER.URL');
		$this->token = param('PKCENTER.TOKEN');
	}

	public function consultaColegioMedico($TipoConsulta, $NroColegiatura, $ApellidoPaterno, $ApellidoMaterno, $Nombres)
    {
        // dd($TipoConsulta, $NroColegiatura, $this->url, $this->token);

		$data = [
			'cmp' => $NroColegiatura,
		];

		$res = Http::withHeaders([
			'Content-Type' => 'application/json',
		])->withToken($this->token)->get($this->url.'/api/ws/search/colegiatura', $data);


		if($res->status()===200){
			return [
				'success' => true,
				'message' => 'Consulta exitosa',
				'data' => $res->json()['data']
			];
		}else {
			return [
				'success' => false,
				'message' => "Error: (code:{$res->status()})",
			];
		}
	}

}
