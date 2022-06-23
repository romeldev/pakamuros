<?php

namespace App\Models;

use App\Classes\SOAP\SOAPClass;
use App\Classes\SOAP\SOAPPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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

    public static function buscarAseguradosDocIdent($tipoDocumento, $nroDocumento)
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
        $url = "http://app.sis.gob.pe/edi/RecepcionTrama.asmx";
        $action = 'http://www.sis.gob.pe/BuscarAsegurados';
        $sisSOAP = new SOAPPost($url,$action);
        $sisSOAP->createXmlUnsigned('SISByFiliacion',$parametros);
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
}
