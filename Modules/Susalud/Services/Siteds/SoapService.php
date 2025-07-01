<?php

namespace Modules\Susalud\Services\Siteds;

use Illuminate\Support\Facades\Http;
USE Illuminate\Http\Client\Response;

class SoapService
{
    public function send(string $endpoint, string $soapAction, string $xmlBody): Response
    {
        return Http::withHeaders([
            'Content-Type' => 'text/xml; charset=utf-8',
            'SOAPAction' => $soapAction
        ])->send('POST', $endpoint, [
            'body' => $xmlBody
        ]);
    }
}
