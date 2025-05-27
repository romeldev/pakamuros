<?php

namespace Modules\Refcon\Services;

use Illuminate\Database\Eloquent\Collection;
use Modules\Refcon\Http\Resources\BandejaReferidoEnviadoResource;
use Modules\Refcon\Models\ConsultaRefcon;
use Modules\Refcon\Models\Referencia;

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
                'res' => $res,
            ];
        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        } 
        
    }
    public function saveReferencia($data)
    {  
        try {
            $res = $this->refconService->saveReferencia($data);
            $success = $res['codigo'] == '0000';
            return [
                'success' => $success,
                'code' => $res['codigo'],
                'message' => $res['mensaje'],
                'data' => $res['datos'],
                'res' => $res,
            ];
        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        } 
        
    }

    public function consultaBandejaReferidosEnviados($data)
    {  
        try {
            $res = $this->refconService->consultaBandejaReferidosEnviados($data);
            $res = (new BandejaReferidoEnviadoResource($res))->resolve();
            $success = $res['codigo'] == '0000';
            return [
                'success' => $success,
                'code' => $res['codigo'],
                'message' => $res['mensaje'],
                'data' => $res['datos'],
                'res' => $res,
            ];
        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        } 
        
    }

    public function recibirCita($data){

        try {
            $res = $this->refconService->recibirCita($data);
            $success = $res['codigo'] == '0000';
            return [
                'success' => $success,
                'code' => $res['codigo'],
                'message' => $res['mensaje'],
                'data' => $res['datos'],
                'res' => $res,
            ];
        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        }

    }

    public function recibirReferenciaPaciente($data){

        try {
            $res = $this->refconService->recibirReferenciaPaciente($data);
            $success = $res['codigo'] == '0000';
            return [
                'success' => $success,
                'code' => $res['codigo'],
                'message' => $res['mensaje'],
                'data' => $res['datos'],
                'res' => $res,
            ];
        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        }

    }

	public function consultaReferencia($codEstab, $tipoDocumento, $nroDocumento, $pagina=1, $limite=10)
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

            return [
                'success' => $success,
                'code' => $res['codigo'],
                'message' => $res['mensaje'],
                'data' => $success ? $this->collectionConsultas($res['datos']['datos'] ?? $res['datos']) : $res['datos']['datos'] ?? $res['datos'] ,
                'paginate' =>[
                    "paginas" => $res['datos']["paginas"] ?? 0,
                    "porPagina" => intval($res['datos']["porPagina"] ?? 10),
                    "total" => $res['datos']["total"] ?? 0,
                ]
            ];

        } catch (\Exception $e) {
            return [
				'success' => false,
				'code' => $e->getCode(),
				'message' => 'Exception '.$e->getMessage()
			];
        }  
        
        
	}

    public function listadoUpsByEstab($IdEstab)
    {  
        try {
            $res = $this->refconService->listadoUpsByEstab($IdEstab);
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


    public function collectionConsultas($data)
	{
		$consultas = new Collection();
		foreach ($data as $item) {
            $consulta = ConsultaRefcon::fillFromApi($item['data'] ?? $item);
			$consultas->push($consulta);
		}
		return $consultas;
	}

    public function collectionReferencias($data)
	{
		$consultas = new Collection();
		foreach ($data as $item) {
            $consulta = Referencia::fillFromBandeja($data);
			$consultas->push($consulta);
		}
		return $consultas;
	}

}