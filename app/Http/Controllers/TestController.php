<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;

class TestController extends Controller
{
    public function index(Request $request)
    {
        // calcular el tiempo de ejecucion la funcion
        $start = microtime(true);
        // $data = $this->downloadZise(10);
        $data = $this->downloadZise2(10);
        $end = microtime(true);
        $time = $end - $start;
        // mostrar el tiempo en segundo
        dd($time, $data);
    }

    public function downloadZise($loop)
    {
        // descargar imagen desde una url
        $url = '';
        dd('no url');
        $imagen = file_get_contents($url);

        $client = new Client();
        $promises = [];

        for ($i=0; $i < $loop; $i++) { 
            $promises[] = $client->getAsync($url);
        }
        $results = Promise\settle($promises)->wait();

        $responses = [];
        $errors = [];
        foreach ($results as $result) {
            if ($result['state'] === 'fulfilled') {
                $response = $result['value'];
                $contents = $response->getBody()->getContents();
                $responses[] = base64_encode($contents);
            } else {
                $errors[] = $result['reason'];
            }
        }

        return [
            'responses' => count($responses),
            'errors' => count($errors)
        ];
    }

    public function downloadZise2($loop)
    {
        // descargar imagen desde una url
        $url = '';
        dd('no url');
        $imagen = file_get_contents($url);

        $imagens = [];
        for ($i=0; $i < $loop; $i++) { 
            $file = file_get_contents($url);
            $imagens[] = base64_encode($file);
        }
    }
}