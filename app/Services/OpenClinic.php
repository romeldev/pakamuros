<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use GuzzleHttp\Psr7\Utils;

class OpenClinic {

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

            // $api = 'http://172.16.100.90:10088/opensis/arfsisweb/controllers/tramas/savePackageTramas.jsp';
            $api = "{$this->url}/controllers/tramas/savePackageTramas.jsp";

            $request = new GuzzleRequest('POST', $api, $headers);
            $response = $client->sendAsync($request, $options)->wait();
            $httpCode = $response->getStatusCode();
            $body = (string) $response->getBody();
            $data = json_decode($body, true);

            if($httpCode==200){
                $res['success'] = $data['status'];
                $res['message'] = $data['message'];
                $res['data'] = $data;
            }else {
                $res['message'] = "Error: código http {$httpCode}";
            }
        } catch (\Exception $e) {
            $res['message'] = 'Exception: (code:'.$e->getCode().') '.$e->getMessage();
        }
        return $res;
    }

    public function consultarObservaciones($nombrePaquete)
    {
        $path = storage_path("app/procesados/{$nombrePaquete}.txt");

        if(!file_exists($path)){
            return [
                'success' => false,
                // 'message' => "El archivo {$nombrePaquete}.txt no existe",
                'message' => "No se encontro el archivo de observaciones del paquete {$nombrePaquete}",
                'data' => null,
            ];
        }

        $contents = file_get_contents($path);
        
        $lines = explode("\n", $contents);

        // dd($lines);
        $data = [];

        foreach ($lines as $line) {

            if(trim($line)=='') continue;
            
            $parts = explode('|', $line);
            $renaes = $parts[0]?? null;
            $lote = $parts[1]?? null;
            $correlativo = $parts[2]?? null;
            $descripcion = $parts[3]?? null;

            // buscar posicion de los dos puntos de derecha a izquierda
            // $pos = strrpos($text, ':');
            // $codigo = trim(substr($text, 0, $pos));
            // $message = trim(substr($text, $pos+1));

            $data[] = [
                'Renaes' => $renaes,
                'Lote' => $lote,
                'Correlativo' => $correlativo,
                'Descripcion' => $descripcion,
            ];
        }

        return [
            'success' => true,
            'message' => 'Consulta exitosa',
            'data' => $data,
        ];
    }

}