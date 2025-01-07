<?php

namespace App\Services;

use App\SIGH\Models\Common\Auditoria;
use Illuminate\Support\Facades\Http;
use Modules\Common\Models\AuditoriaReniec;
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

        

        $code = $data[0]; // Obtiene el código de estado HTTP
        $respuesta = (string)$data[1]; // Obtiene el cuerpo de la respuesta

    	$refer=request()->headers->get('referer');		
		$posPregunta=strpos($refer,'?');	
		$UrlLocal=substr($refer,0,strpos($refer,'spa') + 4);

		if ($posPregunta ==0)
		{
            $ModuloLocal=substr($refer,strpos($refer,'spa') + 4,(strlen($refer)) - (strpos($refer,'spa') + 4));
		}else{
			$ModuloLocal=substr($refer,strpos($refer,'spa') + 4,(strpos($refer,'?')) - (strpos($refer,'spa') + 4));
		}

        $payload=[ 
			"idApp"=>"Pakamuros",
			"usuario"=> trim(auth()->user()->DNI), 
			"ipUsuario"=> deviceName(), 
			"urlAplicativo"=>$UrlLocal, 
			"moduloAplicativo"=> $ModuloLocal, 
			"tipoDocumentoConsulta"=> "DNI", 
			"numeroDocumentoConsulta"=> $dni, 
			"fechaHoraConsulta"=> now()->format('d-m-Y H:i:s.v'), 
			"respuestaConsulta"=> $code ,
			"observaciones"=> $respuesta 
		];
	
		Auditoria::Agregar(auth()->id(), Auditoria::CONSULTAR, $dni, 'CONSULTA_RENIEC', deviceName(),$payload);
        AuditoriaReniec::Agregar('PAKAMUROS SOFT',trim(auth()->user()->DNI),deviceName(),$UrlLocal,$ModuloLocal,'DNI',$dni,$code,$respuesta,$payload);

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
        $credenciales = (object)[
            'app' => Parametro::findKey('RENIEC.APP'),
            'usuario' => Parametro::findKey('RENIEC.USUARIO'),
            'clave' => Parametro::findKey('RENIEC.CLAVE')
        ];

        $xml = view($config['template'], compact('dni', 'credenciales'))->render();

        $response = Http::withHeaders([
            'content-type' => 'text/xml; charset=utf-8',
            "SOAPAction" => $config['SOAPAction'],
        ])
        ->withBody($xml, 'text/xml; charset=utf-8')
        ->post($servicio);

        // Llamar a método SOAP de interés
        if ($response->status() == 200) {
            $xml = $response->body();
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
