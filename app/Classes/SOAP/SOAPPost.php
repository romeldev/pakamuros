<?php

namespace App\Classes\SOAP;

use App\Classes\SOAP\WS\XmlFormat;
use App\Classes\SOAP\WS\Client\WsClient;
use App\Classes\SOAP\WS\Template;

class SOAPPost
{

    protected $curl;
    protected $url;
    protected $accion;
    protected $xmlUnsigned;

    public function __construct($url,$accion)
    {
        $this->url = $url;
        $this->accion = $accion;
        $this->curl = curl_init();
    }

    public function createXmlUnsigned($xmlView , $data = [])
    {
        $template = new Template();
        $this->xmlUnsigned = XmlFormat::format($template->xml($xmlView, $data));
        return $this->xmlUnsigned;
    }

    public function send()
    {
        curl_setopt_array($this->curl, array(
            CURLOPT_URL => $this->url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $this->xmlUnsigned,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: text/xml; charset=utf-8',
                "SOAPAction: $this->accion",
            ),
        ));

        $str_resp = curl_exec($this->curl);
        curl_close($this->curl);
        $str_resp = str_replace('soap:', '', $str_resp);
        return simplexml_load_string($str_resp);
    }
}
