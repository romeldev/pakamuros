<?php

namespace App\Http\Controllers;

use App\Services\ToolkitService;

use GuzzleHttp\Promise;
use Illuminate\Support\Facades\Http;

class TestController extends Controller
{
    protected ToolkitService $toolkit;

    public function __construct(ToolkitService $toolkit)
    {
        $this->toolkit = $toolkit;
    }

    public function index()
    {
        // $res = $this->toolkit->get('/api/ping');
        // dd([
        //     'status' => $res->status(),
        //     'ok' => $res->ok(),
        //     'successful' => $res->successful(),
        //     'failed' => $res->failed(),
        //     'json' => $res->json(),
        //     'body' => $res->body(),
        //     'headers' => $res->headers(),
        // ]);


      


        // Disparamos varias peticiones asíncronas
        $promises = [
            'uno'    => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'dos' => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'tres'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'cuatro'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'cinco'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'seis'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'siete'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'ocho'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'nueve'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
            'diez'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
        ];

        // Esperamos todas con unwrap() (lanza excepción si alguna falla)
        $responses = Promise\unwrap($promises);

        // Si prefieres tolerar errores:
        // $responses = Promise\settle($promises)->wait();

        // Procesamos cada respuesta
        $result = [];
        foreach ($responses as $key => $response) {
            $result[$key] = $response->json();
        }

        return $result;
    }
}
