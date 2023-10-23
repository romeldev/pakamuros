<?php

namespace App\Models;

use App\Classes\SOAP\SOAPClass;
use App\Classes\SOAP\SOAPPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class SisFiliacion extends Model
{
    protected $connection = 'sqlsrv_sigh_externa';
    protected $table = 'SisFiliaciones';
    protected $primaryKey = 'idSiasis';
    public $incrementing = false;
    public $timestamps = false;
    protected $dateFormat = 'Ymd H:i:s';


    protected $fillable = [
        'idSiasis',
        'Codigo',
        'AfiliacionDisa',
        'AfiliacionTipoFormato',
        'AfiliacionNroFormato',
        'AfiliacionNroIntegrante',
        'DocumentoTipo',
        'CodigoEstablAdscripcion',
        'AfiliacionFecha',
        'Paterno',
        'Materno',
        'Pnombre',
        'Onombres',
        'Genero',
        'Fnacimiento',
        'IdDistritoDomicilio',
        'Estado',
        'Fbaja',
        'DocumentoNumero',
        'MotivoBaja',
        'FbajaOK'
    ];

    protected $casts = [
        'Genero' => 'boolean',
        'Estado' => 'boolean',
    ];

    public static function tipoFormatoSIS()
    {
        return DB::connection("sqlsrv_sigh_sis")->select("EXEC TipoFormatoSIS");
    }

    public function getFecCaducidadAttribute()
    {
        $value = $this->attributes['Fbaja'];
        return str_replace('/', '-', $value);
    }

    public function getSisTextAttribute()
    {
        return implode('-', [$this->AfiliacionDisa, $this->AfiliacionTipoFormato, $this->AfiliacionNroFormato]);
    }

    public static function buscarAseguradosDocIdent($tipoDocumento, $nroDocumento)
    {
        $servicio   = "http://app.sis.gob.pe/edi/sisws.asmx?wsdl";
        $usuarioWS  = "sisws";
        $claveWS    = "g525nke54su";
        $codRENAES  = "04210";

        // Instanciar SOAP instance
        $xml = '<soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
        <soap12:Header>
          <CredencialWS xmlns="http://www.sis.gob.pe/">
            <Usuario>sisws</Usuario>
            <Clave>g525nke54su</Clave>
          </CredencialWS>
        </soap12:Header>
        <soap12:Body>
          <BuscarAseguradosDocIdent xmlns="http://www.sis.gob.pe/">
            <IdEess>04210</IdEess>
            <TipoDoc>' . $tipoDocumento . '</TipoDoc>
            <Documento>' . $nroDocumento . '</Documento>
          </BuscarAseguradosDocIdent>
        </soap12:Body>
      </soap12:Envelope>';
        //dd($headers);
        $fetchService = config('app.fetch_bridge');

        $response = Http::withHeaders([
            'User-Agent' => request()->header('X-User-Agent') ?? request()->header('User-Agent'),
        ])->post($fetchService, [
            'url' => 'http://app.sis.gob.pe/edi/sisws.asmx',
            'method' => 'POST',
            'body' => $xml,
            'headers' => [
                'content-type' => 'text/xml; charset=utf-8',
                "SOAPAction" => "http://www.sis.gob.pe/BuscarAseguradosDocIdent",
                'User-Agent' => request()->header('X-User-Agent') ?? request()->header('User-Agent'),
            ]
        ]);


        // Llamar a método SOAP de interés
        if ($response->status() == 200) {
            $xml = $response->json();
            $xml = str_replace('soap:', '', $xml);
            $xml = simplexml_load_string($xml);
            if (isset($xml->Body->BuscarAseguradosDocIdentResponse->BuscarAseguradosDocIdentResult)) {
                $respuesta = (string)$xml->Body->BuscarAseguradosDocIdentResponse->BuscarAseguradosDocIdentResult;
                $respuestaArray = explode('|', $respuesta);
                return $respuestaArray;
            }
        }
        return null;
    }
    public static function buscarAseguradosDocIdentSlow($tipoDocumento, $nroDocumento)
    {
        $servicio   = "http://app.sis.gob.pe/edi/sisws.asmx?wsdl";
        $usuarioWS  = "sisws";
        $claveWS    = "g525nke54su";
        $codRENAES  = "04210";

        // Instanciar SOAP instance
        $oSoapClient = new \nusoap_client($servicio, true);
        $headers = '<CredencialWS xmlns="http://www.sis.gob.pe/">';
        $headers .= "<Usuario>$usuarioWS</Usuario>";
        $headers .= "<Clave>$claveWS</Clave>";
        $headers .= "</CredencialWS>";
        //dd($headers);
        $oSoapClient->setHeaders($headers);

        // Llamar a método SOAP de interés
        $parametros = array('IdEess' => $codRENAES, 'TipoDoc' => $tipoDocumento, 'Documento' => $nroDocumento);
        $respuesta = $oSoapClient->call("BuscarAseguradosDocIdent", $parametros);
        if (count($respuesta) > 0 && strlen($respuesta["BuscarAseguradosDocIdentResult"]) > 0) {
            $respuesta = utf8_encode($respuesta["BuscarAseguradosDocIdentResult"]);
            $respuestaArray = explode('|', $respuesta);
            return $respuestaArray;
        } else {
            return null;
        }
    }

    public static function buscarAseguradosDEPRECATED($disa, $codTabla, $tipoFormato, $contrato, $correlativo)
    {
        $servicio = "http://app.sis.gob.pe/edi/RecepcionTrama.asmx?wsdl";
        // Instanciar SOAP
        $oSoapClient                    = new \nusoap_client($servicio, true);
        $parametros                     = array();
        $parametros["Disa"]             = $disa;
        $parametros["TipoFormato"]      = $tipoFormato;
        $parametros["Contrato"]         = $contrato;
        $parametros["Correlativo"]      = $correlativo;
        $parametros["CodTabla"]         = $codTabla;
        $respuesta = $oSoapClient->call("BuscarAsegurados", $parametros);

        if (count($respuesta) > 0 && strlen($respuesta["BuscarAseguradosResult"]) > 0) {
            $respuesta = utf8_encode($respuesta["BuscarAseguradosResult"]);
            $respuestaArray = explode('|', $respuesta);
            return ($respuestaArray[0] == "-1") ? null : $respuestaArray;
        } else {
            return null;
        }
    }

    public static function buscarAsegurados($disa, $codTabla, $tipoFormato, $contrato, $correlativo)
    {
        $parametros  = (object)[
            "Disa"         => $disa,
            "TipoFormato"  => $tipoFormato,
            "Contrato"     => $contrato,
            "Correlativo"  => $correlativo,
            "CodTabla"     => $codTabla
        ];

        // dd($parametros);
        
        $xml = (new SOAPPost(null, null))->createXmlUnsigned('SISByFiliacion', $parametros);

        $fetchService = config('app.fetch_bridge');
        // $fetchService = 'https://google.com';

        try {
            $response = Http::withHeaders([
                'User-Agent' => request()->header('X-User-Agent') ?? request()->header('User-Agent'),
            ])->post($fetchService, [
                'url' => 'http://app.sis.gob.pe/edi/RecepcionTrama.asmx',
                'method' => 'POST',
                'body' => $xml,
                'headers' => [
                    'content-type' => 'text/xml; charset=utf-8',
                    "SOAPAction" => "http://www.sis.gob.pe/BuscarAsegurados",
                    'User-Agent' => request()->header('X-User-Agent') ?? request()->header('User-Agent'),
                ]
            ]);

            if ($response->status()===200) {

                $xml = $response->json();
                $xml = str_replace('soap:', '', $xml);
                $xml = simplexml_load_string($xml);


                $respuesta = ((array) $xml->Body->BuscarAseguradosResponse->BuscarAseguradosResult)[0]?? null;



                if ( $respuesta ) {
                    $respuesta = utf8_encode($respuesta);
                    $respuestaArray = explode('|', $respuesta);
                    $data = ($respuestaArray[0] == "-1") ? null : $respuestaArray;

                    if($data){
                        $result = [
                            'success' => true,
                            'data' => $data,
                        ];
                    }else {
                        $result = [
                            'success' => false,
                            'error' => 'NO SE ENCONTRO AFILIACION',
                        ];
                    }
                } else {
                    $respuestaError = ((array) $xml->Body->Fault->faultstring)[0]?? null;
                    $result = [
                        'success' => false,
                        'error' => $respuestaError,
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
                'error' => $e->getMessage()
            ];
        }

        // dd($result);
        return $result;
    }

    // NOTE: Deprecated
    public static function buscarAseguradosToSlow($disa, $codTabla, $tipoFormato, $contrato, $correlativo)
    {
        $parametros  = (object)[
            "Disa"         => $disa,
            "TipoFormato"  => $tipoFormato,
            "Contrato"     => $contrato,
            "Correlativo"  => $correlativo,
            "CodTabla"     => $codTabla
        ];
        $url = "http://app.sis.gob.pe/edi/RecepcionTrama.asmx";
        $action = 'http://www.sis.gob.pe/BuscarAsegurados';
        $sisSOAP = new SOAPPost($url, $action);
        $sisSOAP->createXmlUnsigned('SISByFiliacion', $parametros);
        $xml = $sisSOAP->send();
        $respuesta = $xml->Body->BuscarAseguradosResponse->BuscarAseguradosResult;

        if (count($respuesta) > 0) {
            $respuesta = utf8_encode($respuesta);
            $respuestaArray = explode('|', $respuesta);
            return ($respuestaArray[0] == "-1") ? null : $respuestaArray;
        } else {
            return null;
        }
    }


    public static function registrarActualizarAsegurado($asegurado)
    {
        $oAsegurado = SisFiliacion::find($asegurado[0]) ?? new SisFiliacion();
        $oAsegurado->idSiasis = $asegurado[0];
        $oAsegurado->Codigo = $asegurado[1];
        $oAsegurado->AfiliacionDisa = $asegurado[2];
        $oAsegurado->AfiliacionTipoFormato = $asegurado[3];
        $oAsegurado->AfiliacionNroFormato = $asegurado[4];
        $oAsegurado->AfiliacionNroIntegrante = strlen($asegurado[5]) == 0 ? null : $asegurado[5];
        $oAsegurado->DocumentoTipo = $asegurado[6];
        $oAsegurado->CodigoEstablAdscripcion = $asegurado[7];
        $oAsegurado->AfiliacionFecha = $asegurado[8];
        $oAsegurado->Paterno = $asegurado[9];
        $oAsegurado->Materno = $asegurado[10];
        $oAsegurado->Pnombre = $asegurado[11];
        $oAsegurado->Onombres = $asegurado[12];
        $oAsegurado->Genero = $asegurado[13];
        $oAsegurado->Fnacimiento = $asegurado[14];
        $oAsegurado->IdDistritoDomicilio = $asegurado[15];
        $oAsegurado->Estado = $asegurado[16];
        $oAsegurado->Fbaja = $asegurado[17];
        $oAsegurado->DocumentoNumero = ($oAsegurado->DocumentoTipo == "1") ? (strlen($asegurado[18]) > 0 ? $asegurado[18] : $oAsegurado->AfiliacionNroFormato) : null;
        $oAsegurado->MotivoBaja = null;
        $oAsegurado->FbajaOK = null;
        $oAsegurado->save();
        return $oAsegurado;
    }
}
