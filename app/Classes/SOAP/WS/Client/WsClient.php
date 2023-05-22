<?php

namespace App\Classes\SOAP\WS\Client;

use App\CoreFacturalo\WS\Client\WsSecurityHeader;
use SoapClient;

class WsClient
{
    private $client;

    /**
     * soapClient constructor
     *
     * @param string $wsdl URL of WSDL
     * @param string $parameters Soap's parameters
     */
    public function __construct($wsdl = '', $parameters = [])
    {
        if (empty($wsdl)) {
            $wsdl = 'http://app.sis.gob.pe/edi/RecepcionTrama.asmx?wsdl';
        }
        $this->client = curl_init();
        curl_setopt($this->client, CURLOPT_URL, $wsdl);
        curl_setopt($this->client, CURLOPT_VERBOSE, 1);
        curl_setopt($this->client, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($this->client, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($this->client, CURLOPT_POST, 1);
        curl_setopt($this->client, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($this->client, CURLOPT_HTTPHEADER, array('Content-Type: text/xml'));
    }

    /**
     * SET url of service.
     * @param string $url
     */
    public function setService($url)
    {
        curl_setopt($this->client, CURLOPT_URL, $url);
    }
    /**
     *
     * @param $function
     * @param $xml
     */
    public function call($xml)
    {
        curl_setopt($this->client, CURLOPT_POSTFIELDS, $xml);
        $sOutput = curl_exec($this->client);
        curl_close($this->client);
        return $sOutput;
    }
}
