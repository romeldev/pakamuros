<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

class Identidad extends ModelBase {

    protected $table = 'identidades';

    protected $primaryKey = 'IdIdentidad';

    protected $fillable = [

    ];

    protected $casts = [

    ];


    public static function findReniec($NroDocumento)
    {
        $client = new Client();

        $headers = [
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => 'http://tempuri.org/obtenerDatosCompletos'
        ];

        $body =
        '<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
            <soap:Header>
                <Credencialmq xmlns="http://tempuri.org/">
                <app>HJDC</app>
                <usuario>42910316</usuario>
                <clave>j4-3nM_4rC4</clave>
                </Credencialmq>
            </soap:Header>
            <soap:Body>
                <obtenerDatosCompletos xmlns="http://tempuri.org/">
                <nrodoc>'.$NroDocumento.'</nrodoc>
                </obtenerDatosCompletos>
            </soap:Body>
        </soap:Envelope>';

        $request = new Request('POST', 'http://wsvmin.minsa.gob.pe/wsreniecmq/serviciomq.asmx', $headers, $body);
        $res = $client->sendAsync($request)->wait();

        $code = $res->getStatusCode(); // Obtiene el código de estado HTTP
        $data = (string) $res->getBody(); // Obtiene el cuerpo de la respuesta

        if($code==200){
            $xml = str_replace('soap:', '', $data);
            $xml = simplexml_load_string($xml);
            $data = (array) $xml->Body->obtenerDatosCompletosResponse->obtenerDatosCompletosResult->string;

            return [
                'state' => true,
                'data' => $data,
            ];

        }else {
            return [
                'state' => false,
                'message' => "Error estatus: {$code}",
            ];
        }
    }
}
