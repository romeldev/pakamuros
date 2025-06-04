<?php

namespace App\Services;

use GuzzleHttp\Client;
use Modules\Common\Models\Parametro;
use Illuminate\Support\Facades\Http;

class ServicePersonData
{
    public static function ruc($ruc)
    {

        if (strlen($ruc) != 11) return ['success' => false, 'message' => 'El número de RUC debe tener 11 dígitos.'];
        $url = Parametro::findKey('PKCENTER.URL');
        $token = Parametro::findKey('PKCENTER.TOKEN');

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(15)
            ->withoutVerifying()
            ->get($url . '/api/sunat/consulta/ruc/' . $ruc);

        if (!$response->ok() || !$response->json()) {
            throw new \Exception("No se encuentra resultados en la busqueda");
        }

        return $response->json();
    }

    public static function service($type, $number)
    {

        $url = config('configuration.api_service_url', 'https://apiperu.dev');
        $token = config('configuration.api_service_token', '7888de5a57b22cd4c729957b37f4a4f77529c2b4729831da68371c2be77062c4');

        $client = new Client(['base_uri' => $url, 'verify' => false]);
        $parameters = [
            'http_errors' => false,
            'connect_timeout' => 5,
            'headers' => [
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ],
        ];

        $res = $client->request('GET', '/api/' . $type . '/' . $number, $parameters);
        $response = json_decode($res->getBody()->getContents(), true);

        return $response;
    }
}
