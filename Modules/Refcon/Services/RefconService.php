<?php

namespace Modules\Refcon\Services;

use Modules\Refcon\Contracts\RefconServiceInterface;
use Illuminate\Support\Facades\Http;
use Modules\Log\Models\ExternalApiStat;

class RefconService implements RefconServiceInterface
{
    protected $real;

    private $ipcliente;
    private $username;
    private $password;
    private $url;
  

    public function __construct($real=true)
    {
        $this->real = $real;
        $this->ipcliente = param('REFCON.IP_CLIENT');
        $this->username = param('REFCON.USERNAME');
        $this->password = param('REFCON.PASSWORD');
        $this->url = param('REFCON.URL_INTEGRA');

        if(!$this->real) $this->configFakeServices();
    }


	public function saveContrareferencia($data): array
	{   
        $slug = 'servicio/v1.0.0/saveContrareferencia';
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, $data);
      
        return $res;
	}

    public function saveReferencia($data, $emergencia=false): array
	{   
        if($emergencia) $slug = 'servicio/v1.0.0/saveReferenciaEmergencia';
        else $slug = 'servicio/v1.0.0/saveReferencia';
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, $data);
      
        return $res;
	}

    public function consultaReferencia($data)
    {   
        // consultar a produccion 
        #$this->url = 'https://servicios.minsa.gob.pe/mcs-servicios-refcon';
        #$this->password = '';

        $slug = 'servicio/v1.0.0/consultaReferencia';
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, $data);
        $this->saveApiStat($data, $res);
        
        return $res;
    }

    public function listadoUpsByEstab($IdEstab, $emergencia = false){
        if($emergencia) $slug = 'servicio/v1.0.0/listadoUpsEmergencia/'.$IdEstab;
        else $slug = 'servicio/v1.0.0/listadoUps/'.$IdEstab;
        $url = $this->url.'/'.$slug;
        $res = $this->http('get', $url, null);
      
        return $res;
    }

    public function consultaBandejaReferidosEnviados($data){
        $slug = 'servicio/v1.0.0/consultaBandejaReferidosEnviados';
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, $data);
      
        return $res;
    }

    public function recibirCita($data){
        $slug = 'servicio/v1.0.0/recibirCita';
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, $data);
      
        return $res;
    }

    public function recibirReferenciaPaciente($data){
        $slug = 'servicio/v1.0.0/recibirReferenciaPaciente';
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, $data);
      
        return $res;
    }

    public function consultarEstadoReferencia($codRenipressOrigen, $nroReferencia, $anio){
        $slug = "servicio/v1.0.0/consultaEstadoReferencia/{$codRenipressOrigen}/{$nroReferencia}/{$anio}";
        $url = $this->url.'/'.$slug;
        $res = $this->http('post', $url, null);
      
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

    public function saveApiStat($data, $res){

        $success = $res['codigo'] == '0000';
        ExternalApiStat::create([
            'service_name' => 'refcon',
            'query_type' => 'search_reference',
            'document_number' => $data['numerodocumento'],
            'search_params' => $data,
            'was_successful' => $success,
            'response_code' => $res['codigo'],
            'error_message' => $success ? null : $res['mensaje'],
            'requested_at' => now(),
        ]);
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