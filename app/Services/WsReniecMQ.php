<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class WsReniecMQ
{

    public static function basicToPerson($dni)
    {
        $resp['success'] = false;
        $resp['message'] = 'No se encontró información';
        $data = self::buscarBasico($dni);
        if ($data) {
            $resp['success'] = true;
            $resp['data'] = [
                'nombre_completo' => implode(' ', [$data[2], $data[3], $data[5]]),
                'direccion' => $data[18],
                'direccion_completa' => "{$data[18]}, {$data[14]}-{$data[15]}-{$data[16]}",
                'condicion' => 'HABIDO',
                'estado' => 'ACTIVO',
            ];
            $resp['data']['ubigeo'][] = $data[8];
            $resp['data']['ubigeo'][] = $data[8] . $data[9];
            $resp['data']['ubigeo'][] = $data[8] . $data[9] . $data[10];
        }
        return (object)$resp;
    }

    public static function buscarBasico($dni)
    {
        $params = [
            'SOAPAction' => "http://tempuri.org/obtenerDatosBasicos",
            'template' => 'templates.wsReniecMQ.basico',
        ];

        return self::fetchWS($dni, $params);
    }

    private static function fetchWS($dni, $config)
    {
        $servicio   = "http://wsvmin.minsa.gob.pe/wsreniecmq/serviciomq.asmx";
        // $credenciales = (object)config('wsreniecmq.credentials');
        $credenciales = (object)[
            'app' => Parametro::findKey('RENIEC.APP'),
            'usuario' => Parametro::findKey('RENIEC.USUARIO'),
            'clave' => Parametro::findKey('RENIEC.CLAVE')
        ];

        $xml = view($config['template'], compact('dni', 'credenciales'))->render();
        $fetchService = config('app.fetch_bridge');
        $response = Http::withHeaders([
            'User-Agent' => getUserAgent(),
        ])->post($fetchService, [
            'url' => $servicio,
            'method' => 'POST',
            'body' => $xml,
            'headers' => [
                'content-type' => 'text/xml; charset=utf-8',
                "SOAPAction" => $config['SOAPAction'],
            ]
        ]);


        // Llamar a método SOAP de interés
        if ($response->status() == 200) {
            $xml = $response->json();
            $xml = str_replace('soap:', '', $xml);
            $xml = simplexml_load_string($xml);
            if (isset($xml->Body->obtenerDatosBasicosResponse->obtenerDatosBasicosResult->string)) {
                $respuesta = $xml->Body->obtenerDatosBasicosResponse->obtenerDatosBasicosResult->string;
                $respuesta = (array)$respuesta;
                if ($respuesta[0] != '0000') {
                    throw new \Exception($respuesta[1], 1);
                }
                return $respuesta;
            }
        }
        return null;
    }
}
