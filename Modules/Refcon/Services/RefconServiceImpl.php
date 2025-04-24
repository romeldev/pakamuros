<?php

namespace Modules\Refcon\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Log\Models\ExternalApiStat;
use Modules\Refcon\Models\ConsultaRefcon;

class RefconServiceImpl
{   
    private $refconService;

    public function __construct()
    {
        $this->refconService = new RefconService();
    }

    public function saveContraReferencia($data)
    {  
        try {
            $res = $this->refconService->saveContraReferencia($data);
            $success = $res['codigo'] == '0000';
            return [
                'success' => $success,
                'code' => $res['codigo'],
                'message' => $res['mensaje'],
                'data' => $res['datos'],
            ];
        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        } 
        
    }

	public function consultaReferencia($codEstab, $tipoDocumento, $nroDocumento, $pagina, $limite)
	{   
        try {

            $data = [
                'establecimientoDestino' => ltrim($codEstab,'0'),
                'tipodocumento' => $tipoDocumento,
                'numerodocumento' => $nroDocumento,
                'limite' => $limite,
                'pagina' => $pagina
            ];

            $res = $this->refconService->consultaReferencia($data);

            $success = $res['codigo'] == '0000';

            ExternalApiStat::create([
                'service_name' => 'refcon',
                'query_type' => 'search_reference',
                'document_number' => $nroDocumento,
                'search_params' => $data,
                'was_successful' => $success,
                'response_code' => $res['codigo'],
                'error_message' => $success ? null : $res['mensaje'],
                'requested_at' => now(),
            ]);

            return [
                'success' => $success,
                'code' => $res['codigo'],
                'message' => $res['mensaje'],
                //'data' => $success ? $this->collectionConsultas($res['datos']['datos']) : $res['datos'],
                'data' => $success ? $this->collectionConsultas($res['datos']) : $res['datos'],
                /*'paginate' =>[
                    "paginas" => $res['datos']["paginas"] ?? 1,
                    "porPagina" => $res['datos']["porPagina"] ?? 3,
                    "total" => $res['datos']["total"] ?? null,
                ]*/
            ];

        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        }  
        
        
	}


    public function collectionConsultas($data)
	{
		$consultas = new Collection();
		foreach ($data as $item) {
			//$consulta = ConsultaRefcon::fillFromApi($item['data']);
            $consulta = ConsultaRefcon::fillFromApi($item);
			$consultas->push($consulta);
		}
		return $consultas;
	}

}