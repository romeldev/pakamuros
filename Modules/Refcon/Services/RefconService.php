<?php

namespace Modules\Refcon\Services;

use Modules\Refcon\Contracts\RefconServiceInterface;
use Illuminate\Support\Facades\Http;

class RefconService implements RefconServiceInterface
{
    protected $real;

    public function __construct($real=true)
    {
        $this->real = $real;

        if(!$this->real) $this->configFakeServices();
    }


	public function saveContrareferencia($data): array
	{

        $response = Http::withHeaders([
            'ipclient' => '190.119.93.164',
            'username' => 'USR_00004210',
            'password' => 'demo@2025@',
        ])
        ->post('https://dservicios.minsa.gob.pe/mcs-servicios-refcon/servicio/v1.0.0/saveContrareferencia', $data);

        dd($response->status(), $response->json());

	}

    public function  configFakeServices()
    {
        Http::fake([
            '*/mcs-servicios-refcon/servicio/v1.0.0/saveContrareferencia' => function ($request) {
                $payload = $request->data();
                
                // Simulación de datos dinámicos basados en la solicitud
                $idReferencia = rand(100000, 999999);
                $nroContrareferencia = sprintf('%04d-%05d', rand(1000, 9999), rand(1, 99999));
                
                return Http::response([
                    "codigo" => "0000",
                    "mensaje" => null,
                    "datos" => [
                        "idReferencia" => $idReferencia,
                        "nroContrareferencia" => $nroContrareferencia,
                        "parametrosRecibidos" => $datosEnviados, // Incluir los datos enviados en la respuesta para referencia
                    ]
                ], 200);
            }
        ]);
    }
}