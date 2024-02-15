<?php

namespace App\Services;

use App\Classes\SOAP\SOAPPost;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;

use Illuminate\Support\Facades\Http;
use Modules\Common\Models\Parametro;

class ConsultaSis2 {

    public $usuario;
    public $clave;
    public $dni;
    public $url;

    function __construct()
	{
		$this->usuario = param('CONSULTA_SIS.USUARIO');
		$this->clave = param('CONSULTA_SIS.CLAVE');
		$this->dni = param('CONSULTA_SIS.DNI');
		$this->url = param('CONSULTA_SIS.URL');
		// $this->url = urlIp($this->url);
	}

    public function consultaDocumento($tipoDocumento, $nroDocumento)
	{
		$session = $this->getAutorization($this->usuario, $this->clave);

        $body =
        '<?xml version="1.0" encoding="utf-8"?>
			<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema"
				xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
				<soap:Body>
					<ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
						<intOpcion>1</intOpcion>
						<strAutorizacion>'.$session.'</strAutorizacion>
						<strDni>'.$this->dni.'</strDni>
						<strTipoDocumento>'.$tipoDocumento.'</strTipoDocumento>
						<strNroDocumento>'.$nroDocumento.'</strNroDocumento>
					</ConsultarAfiliadoFuaE>
				</soap:Body>
        </soap:Envelope>';

        $fetchService = config('sis.bridge');

        $response = Http::withHeaders([
            'User-Agent' => getUserAgent(),
        ])->post($fetchService, [
            'url' => 'http://app.sis.gob.pe/sisWSAFI/Service.asmx',
            'method' => 'POST',
            'body' => $body,
            'headers' => [
                'content-type' => 'text/xml; charset=utf-8',
                "SOAPAction" => "http://sis.gob.pe/ConsultarAfiliadoFuaE",
            ]
        ]);

        try {
            $xml = json_decode($response->body());

            $xml = str_replace('soap:', '', $xml);
            $xml = simplexml_load_string($xml);

            $data = (array) $xml->Body->ConsultarAfiliadoFuaEResponse->ConsultarAfiliadoFuaEResult?? null;

            if($data['IdError']==='0') {
                return [
                    'success' => true,
                    'data' => $data,
                ];
            }else {
                return [
                    'success' => false,
                    'message' => "Error: (IdError: {$data['IdError']}) {$data['Resultado']}",
                ];
            }
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
		
	}

    public static function consulta(int $opcion, array $params)
    {
        // TipoDocumento
        // NroDocumento
        // Disa
        // TipoFormato
        // NroContrato
        // Correlativo
        return (new SISFiliacionService())->consultaFiliacion($opcion, $params);
    }

    public function consultaFiliacion(int $opcion, array $params)
    {
        $USER = Parametro::findKey('CONSULTA_SIS.USUARIO');
        $PASS = Parametro::findKey('CONSULTA_SIS.CLAVE');
        $DNI = Parametro::findKey('CONSULTA_SIS.DNI');

        $autorization = $this->getAutorization($USER, $PASS);

        $data = $this->getData($autorization, $DNI, $opcion, $params);

        return $data;
    }

    public function getData($autorization, $dni, $opcion, $params=[])
    {
        $data = [
            'autorization' => $autorization,
            'dni' => $dni,
            'opcion' => $opcion,
            'params' => $params,
        ];

        $xml = view('emergencia::NewSisFiliacion', compact('data'))->render();

        $fetchService = config('sis.bridge');

        // dd($fetchService, $data);

        $response = Http::withHeaders([
            'User-Agent' => getUserAgent(),
        ])->post($fetchService, [
            'url' => 'http://app.sis.gob.pe/sisWSAFI/Service.asmx',
            'method' => 'POST',
            'body' => $xml,
            'headers' => [
                'content-type' => 'text/xml; charset=utf-8',
                "SOAPAction" => "http://sis.gob.pe/ConsultarAfiliadoFuaE",
            ]
        ]);


        // dd(
        //     [
        //         'body' => $response->body(),
        //         'status' => $response->status(),
        //         'ok' => $response->ok(),
        //         'successful' => $response->successful(),
        //         'failed' => $response->failed(),
        //         'serverError' => $response->serverError(),
        //         'clientError' => $response->clientError(),
        //         'headers' => $response->headers(),
        //     ]
        // );



        try {
            $xml = json_decode($response->body());


            $xml = str_replace('soap:', '', $xml);
            $xml = simplexml_load_string($xml);

            $data = null;
            if($response->status()==200) {
                $data = (array) $xml->Body->ConsultarAfiliadoFuaEResponse->ConsultarAfiliadoFuaEResult?? null;

                if($data['IdError']==='0'){
                    $result = [
                        'success' => true,
                        'data' => $data,
                    ];
                }else {
                    $result = [
                        'success' => false,
                        'error' => $data['Resultado'],
                    ];
                }
            }else {
                $result = [
                    'success' => false,
                    'error' => 'Error ['.$response->status().'] en la respuesta del servicio',
                ];
            }
        } catch (\Exception $e) {
            $result = [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }

        return $result;
    }

    public function getAutorization($usuario, $clave)
    {
        try {
            $xml = $this->buildCredenciales($usuario, $clave);

            $fetchService = config('sis.bridge');

            $response = Http::withHeaders([
                'User-Agent' => getUserAgent(),
            ])->post($fetchService, [
                'url' => 'http://app.sis.gob.pe/sisWSAFI/Service.asmx',
                'method' => 'POST',
                'body' => $xml,
                'headers' => [
                    'content-type' => 'text/xml; charset=utf-8',
                    "SOAPAction" => "http://sis.gob.pe/GetSession",
                ]
            ]);

            $xml = json_decode($response->body());

            $xml = str_replace('soap:', '', $xml);

            $xml = simplexml_load_string($xml);
            $session = (string) $xml->Body->GetSessionResponse->GetSessionResult;
            return $session;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function buildData($autorization, $dni, $opcion, $params)
    {
        $config = "";

        foreach($params as $key => $value)
        {
            if(trim($value)!='') {
                $config .= "<str$key>$value</str$key>\n";
            }
        }
        // dd($config);

        $xml = '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
          <soap:Body>
            <ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
              <intOpcion>'.$opcion.'</intOpcion>
              <strAutorizacion>'.$autorization.'</strAutorizacion>
              <strDni>'.$dni.'</strDni>
              '.$config.'
            </ConsultarAfiliadoFuaE>
          </soap:Body>
        </soap:Envelope>';
        return $xml;

        return '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
          <soap:Body>
            <ConsultarAfiliadoFuaE xmlns="http://sis.gob.pe/">
              <intOpcion>'.$opcion.'</intOpcion>
              <strAutorizacion>'.$autorization.'</strAutorizacion>
              <strDni>'.$dni.'</strDni>
              <strTipoDocumento>1</strTipoDocumento>
              <strNroDocumento>44434903</strNroDocumento>

              <strDisa></strDisa>
              <strTipoFormato></strTipoFormato>
              <strNroContrato></strNroContrato>
              <strCorrelativo></strCorrelativo>
            </ConsultarAfiliadoFuaE>
          </soap:Body>
        </soap:Envelope>';
    }

    public function buildCredenciales($usuario, $clave)
    {
        return '<?xml version="1.0" encoding="utf-8"?>
        <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
        <soap:Body>
            <GetSession xmlns="http://sis.gob.pe/">
            <strUsuario>'.$usuario.'</strUsuario>
            <strClave>'.$clave.'</strClave>
            </GetSession>
        </soap:Body>
        </soap:Envelope>';
    }

    public function fetch($url, $data, $headers=[])
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data,
            // CURLOPT_HTTPHEADER => array(
            //     'Content-Type: text/xml; charset=utf-8',
            //     "SOAPAction: http://sis.gob.pe/ConsultarAfiliadoFuaE",
            // ),
        ));

        $str_resp = curl_exec($curl);
        curl_close($curl);
        $str_resp = str_replace('soap:', '', $str_resp);
        $xml = simplexml_load_string($str_resp);
        return $xml;
    }
}
