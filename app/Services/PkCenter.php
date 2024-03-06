<?php

namespace App\Services;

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

	public function fetch($method, $slug, $data)
	{
		$res = [
			'success' => false,
			'message' => null,
			'data' => null,
		];
		try {
			$response = Http::withHeaders([
				'Accept' => 'application/json',
			])->withToken($this->token)->$method($this->url.$slug, $data);
	
			$code = $response->status();
			$data = $response->json();

			if($code===200){
				$res['success'] = $data['success'];
				$res['message'] = $data['message'];
				$res['data'] = $data['data'];
			}else {
				$res['message'] = "HTTP Error: {$code}";
				if($code===422){
					$res['data'] = $data['errors'];
				}
			}
		} catch (\Exception $e) {
			$res['message'] = 'Exception: (code:'.$e->getCode().') '.$e->getMessage();
		}

		return $res;
	}

	public function searchSis($type, $document_type=null, $document_number=null, $disa=null, $format=null, $contract=null, $correlative=null)
	{
		return $this->fetch('post', '/api/ws/search/sis', [
			'type' => $type,
			'document_type' => $document_type,
			'document_number' => $document_number,
			'disa' => $disa,
			'format' => $format,
			'contract' => $contract,
			'correlative' => $correlative,
		]);
	}

	public function searchDni($document_number)
	{
		return $this->fetch('post', '/api/ws/search/dni', [
			'document_number' => $document_number,
		]);
	}

	public function searchColegioMedico($type=1, $cmp=null, $apellido_paterno=null, $apellido_materno=null, $nombres=null)
    {
		return $this->fetch('get', '/api/ws/search/colegiatura', [
			'type' => $type,
			'cmp' => $cmp,
			'apellido_paterno' => $apellido_paterno,
			'apellido_materno' => $apellido_materno,
			'nombres' => $nombres,
		]);
	}

}
