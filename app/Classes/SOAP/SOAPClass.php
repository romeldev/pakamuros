<?php

use FontLib\Table\Type\name;

namespace App\Classes\SOAP;

use Exeption;
use App\Classes\SOAP\WS\XmlFormat;
use App\Classes\SOAP\WS\Client\WsClient;
use App\Classes\SOAP\WS\Template;

class SOAPClass {

    protected $wsClient;
    protected $xmlUnsigned;
    protected $data;

    public function __construct(Object $data)
    {
          $this->wsClient = new WsClient();
          $this->data     = $data;
    }

    public function createXmlUnsigned($xmlView = 'SISByFiliacion' )
    {
        $template = new Template();
        $this->xmlUnsigned = XmlFormat::format($template->xml($xmlView, $this->data));
    }
    public function send()
    {
        $str_resp =  $this->wsClient->call($this->xmlUnsigned);
        $str_resp = str_replace('soap:', '', $str_resp);
        return simplexml_load_string($str_resp);
    }

}
