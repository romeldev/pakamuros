<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Utils;

class Arfsis {

    public $url;
    public $usuario;
    public $clave;

    public function __construct()
    {
        $this->url = param('ARFSIS.URL');
        $this->usuario = param('ARFSIS.USUARIO');
        $this->clave = param('ARFSIS.CLAVE');
        // $this->url = "http://172.16.100.90:10088/opensis/arfsisweb";
        // $this->usuario = "43122871";
        // $this->clave = "43122871";
    }

    public function enviarPaquete($path)
    {
        $client = new GuzzleClient();

        $headers = [];

        $options = [
            'multipart' => [
                [
                    'name' => 'usuario',
                    'contents' => $this->usuario
                ],
                [
                    'name' => 'password',
                    'contents' => $this->clave
                ],
                [
                    'name' => 'file',
                    'contents' => Utils::tryFopen($path, 'r'),
                    'filename' => basename($path),
                    'headers'  => [
                        'Content-Type' => '<Content-type header>'
                    ]
                ]
            ]
        ];

        try {

            // $api = "{$this->url}/controllers/tramas/savePackageTramas.jsp";
            $api = 'http://172.16.100.90:10088/opensis/arfsisweb/controllers/tramas/savePackageTramas.jsp';

            $request = new GuzzleRequest('POST', $api, $headers);
            $response = $client->sendAsync($request, $options)->wait();
            $httpCode = $response->getStatusCode();
            $body = (string) $response->getBody();
            $data = json_decode($body, true);

            if($httpCode==200){
                $res['success'] = true;
                $res['message'] = 'Consulta exitosa';
                $res['data'] = $data;
            }else {
                $res['message'] = "Error: código http {$httpCode}";
            }
        } catch (\Exception $e) {
            $res['message'] = 'Exception: (code:'.$e->getCode().') '.$e->getMessage();
        }
        return $res;
    }

}