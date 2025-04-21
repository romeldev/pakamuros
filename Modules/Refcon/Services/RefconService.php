<?php

namespace Modules\Refcon\Services;

use Modules\Refcon\Contracts\RefconServiceInterface;
use Illuminate\Support\Facades\Http;
use Modules\Log\Models\ExternalApiStat;

use Illuminate\Database\Eloquent\Collection;
use Modules\Refcon\Models\ConsultaRefcon;

class RefconService implements RefconServiceInterface
{
    protected $real;

    private $ipcliente = '190.119.93.164';
    private $username = 'USR_00004210';
    private $password = 'demo@2025@';

    //private $urlContra = 'https://pidesalud.minsa.gob.pe/mcs-sihce-refcon/refcon/integracion/v1.0/contrareferencia/saveContrareferencia';   // PROD
    private $urlContra =                     'https://dservicios.minsa.gob.pe/mcs-servicios-refcon/servicio/v1.0.0/saveContrareferencia'; // DEMO

    private $url = 'https://dservicios.minsa.gob.pe/mcs-servicios-refcon';

    public function __construct($real=true)
    {
        $this->real = $real;

        if(!$this->real) $this->configFakeServices();
    }


	public function saveContrareferencia($data): array
	{   
        $slug = 'servicio/v1.0.0/consultaReferencia';
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, $data);
      
        return $res;
	}

    public function consultaReferencia($data)
    {
        $slug = 'servicio/v1.0.0/saveContrareferencia';
        $url = $this->url.'/'.$slug;

        try {
            $res = $this->http('post', $url, $data);
            if($res->status()==200){
				$data = $res->json();
				$codigo = $data['codigo'];
				$message = $data['message'];
				$data = $data['datos'] ?? '';
				$success = $codigo==='0000';

                ExternalApiStat::create([
                    'service_name' => 'refcon',
                    'query_type' => 'search_reference',
                    'document_number' => $NroDocumento,
                    'search_params' => $body,
                    'was_successful' => $success,
                    'response_code' => $codigo,
                    'error_message' => $success ? null : $message,
                    'requested_at' => now(),
                ]);

				if($success) $data = $this->collectionConsultas($data);

				return [
					'success' => $success,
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
        
      
        return $res;
    }




    public function http($method, $url, $payload)
    {
        $response =  Http::withHeaders([
            'ipclient' => $this->ipcliente,
            'username' => $this->username,
            'password' => $this->password,
        ])->$method($url, $payload);

        $code = $response->status();
        $data = $response->json();

        \Log::info("send_contra_code", [$code]);
        \Log::info("send_contra_data", $data);
        
        if($code === 200) {
            return $data;
        }else {
            throw new \Exception('Error http con codigo '.$code);
        }
    }

    public function http2($method, $url, $payload)
    {
        $success = false;
        $message = null;
        $data = null;
        try {
            $response =  Http::withHeaders([
                'ipclient' => '190.119.93.164',
                'username' => 'USR_00004210',
                'password' => 'demo@2025@',
            ])->$method($url, $payload);

            $code = $response->status();
            $data = $response->json();
            
            if($code === 200) {
                $codigo = $data['codigo']?? null;
                if($codigo == '0000') {
                    $message = 'Operación exitosa';
                    $success = true;
                }else {
                    $message = $data['mensaje'];
                }
            }else {
                $message = 'Error http con codigo '.$code;
            }
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        return compact('success', 'message', 'data');
    }


    public function collectionConsultas($data)
	{
		$consultas = new Collection();
		foreach ($data as $item) {
			$consulta = ConsultaRefcon::fillFromApi($item);
			$consultas->push($consulta);
		}
		return $consultas;
	}


    public function  configFakeServices()
    {
        Http::fake([
            // '*/mcs-servicios-refcon/servicio/v1.0.0/saveContrareferencia' => function ($request) {
            '*/saveContrareferencia' => function ($request) {
                // dd('envio fake');

                sleep(2);
                $payload = $request->data();
                
                $codigoIpress = param('DATOS_GENERALES.CODIGO');
                $idReferencia = rand(10000000, 99999999);
                $nroContrareferencia = $codigoIpress.'-'.\Str::padLeft(rand(0, 999999), 6, '0');
                
                // return Http::response([
                //     "codigo" => "0000",
                //     "mensaje" => null,
                //     "datos" => [
                //         "idReferencia" => $idReferencia,
                //         "nroContrareferencia" => $nroContrareferencia,
                //         "mensajeRespuesta" => null,
                //     ]
                // ], 200);

                return Http::response([
                    "respuesta" => [
                        "codRespuesta" => "0000",
                        "messageRespuesta" => "Registro satisfactorio"
                    ],
                    "idreferencia" => $idReferencia,
                    "nro_contrareferencia" => $nroContrareferencia
                ], 200);


                // CODIGO: 200, PERO FALLA LA OPERACION
                // {
                //     "codigo": "6000",
                //     "mensaje": "Error de validacion de campos requeridos, formatos y valores",
                //     "datos": "El usuario, password y codigoUnicoDestino no tiene autorización para el consumo del servicio"
                // }
            }
        ]);
    }
}