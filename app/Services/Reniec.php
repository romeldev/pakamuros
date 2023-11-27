<?php

namespace App\Services;

use App\Models\ModelBase;
use GuzzleHttp\Client as GuzzleClient;

use GuzzleHttp\Psr7\Request as GuzzleRequest;


class Reniec extends ModelBase
{
    protected $fillable = [
    ];

    public static function search($dni)
    {
        return (new self)->fetchDataRenic($dni);
    }

    public function fetchDataRenic($NroDocumento)
    {
        $client = new GuzzleClient();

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

        $request = new GuzzleRequest('POST', 'http://wsvmin.minsa.gob.pe/wsreniecmq/serviciomq.asmx', $headers, $body);
        $res = $client->sendAsync($request)->wait();

        $code = $res->getStatusCode(); // Obtiene el código de estado HTTP
        $data = (string) $res->getBody(); // Obtiene el cuerpo de la respuesta

        if($code==200){
            $xml = str_replace('soap:', '', $data);
            $xml = simplexml_load_string($xml);
            $data = (array) $xml->Body->obtenerDatosCompletosResponse->obtenerDatosCompletosResult->string;

            if($data[0]=="0000"){
                $props = $this->mapData($data);
                return [
                    'status' => true,
                    'data' => $props,
                ];
            }else {
                return [
                    'status' => false,
                    'message' => "Error: {$data[0]}",
                ];
            }
        }else {
            return [
                'status' => false,
                'message' => "Error estatus: {$code}",
            ];
        }
    }

    public function mapData($data)
    {
        $props = [
            'NroDocumento' => $this->clearValue($data[2]),
            'DigitoVerificacion' => $this->clearValue($data[3]),
            'ApellidoPaterno' => $this->clearValue($data[4]),
            'ApellidoMaterno' => $this->clearValue($data[5]),
            'ApellidoCasada' => $this->clearValue($data[6]),
            'Nombres' => $this->clearValue($data[7]),
            'CodUbiContDomi' => $this->clearValue($data[8]),
            'CodUbiPaisDomi' => $this->clearValue($data[9]),
            'CodUbiDepaDomi' => $this->clearValue($data[10]),
            'CodUbiProvDomi' => $this->clearValue($data[11]),
            'CodUbiDistDomi' => $this->clearValue($data[12]),
            'ContDomi' => $this->clearValue($data[13]),
            'PaisDomi' => $this->clearValue($data[15]),
            'DepaDomi' => $this->clearValue($data[16]),
            'ProvDomi' => $this->clearValue($data[17]),
            'DistDomi' => $this->clearValue($data[18]),
            'EstadoCivil' => $this->clearValue($data[19]),
            'Sexo' => $this->clearValue($data[20]),
            'CodUbiContNaci' => $this->clearValue($data[21]),
            'CodUbiPaisNaci' => $this->clearValue($data[22]),
            'CodUbiDepaNaci' => $this->clearValue($data[23]),
            'CodUbiProvNaci' => $this->clearValue($data[24]),
            'CodUbiDistNaci' => $this->clearValue($data[25]),
            'ContNaci' => null,
            'PaisNaci' => null,
            'DepaNaci' => $this->clearValue($data[26]),
            'ProvNaci' => $this->clearValue($data[27]),
            'DistNaci' => $this->clearValue($data[28]),
            'FechaNaci' => $this->clearValue($data[29]),
            'NombrePadre' => $this->clearValue($data[30]),
            'NombreMadre' => $this->clearValue($data[31]),
            'FechaInscripcion' => $this->clearValue($data[32]),
            'FechaExpedicion' => $this->clearValue($data[33]),

            'Restriccion' => $this->clearValue($data[34]),
            'PrefijoDireccion' => $this->clearValue($data[35]),
            'Direccion' => $this->clearValue($data[36]),

            'NumeroDireccion' => null,
            'BlockChalet' => null,
            'Interior' => null,
            'Urbanizacion' => null,
            'Etapa' => null,
            'Manzana' => null,
            'Lote' => null,
            'PrefijoBlockChalet' => null,
            'PrefijoDepPisoInterior' => null,
            'PrefijoUrbCondResid' => null,
            'Reservado' => null,

            'Imagen' => $this->clearValue($data[47]),
            'Firma' => $this->clearValue($data[48]),
        ];

        return $props;
    }

    public function clearValue($value)
    {
        $value = (string) $value;
        if($value==='' || $value==='SIN DATOS'){
            return null;
        }else {
            return $value;
        }
    }
}
