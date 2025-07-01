<?php

namespace Modules\Susalud\Services\Siteds;

use Illuminate\Support\Facades\Http;

class ConsultaCatalogosService
{
    public function send($request)
    {
        $message = view('susalud::siteds.consulta_catalogos', [
            'nuVersion' => '171',
            'noArchivo' => 'archivoPruebaCor3e18.xml',
        ])->render();

        // $message = "<SincroCatalogoRequest xmlns=\"http://www.susalud.gob.pe/acreditacion/SincroCatalogoRequest.xsd\"><nuVersion>1.0</nuVersion><noArchivo>catalogo.xml</noArchivo></SincroCatalogoRequest>";

        $body = [
            "host" => "app3.susalud.gob.pe",
            "port" => "1430",
            "queueManager" => "QM.999.998.AC",
            "channel" => "CH.SUSALUD.IPRESS_SC",
            "inputQueue" => "QL.995.AC.004X.IN",
            "outputQueue" => "QL.995.AC.004X.OUT",
            "message" => $message,
        ];

        $response = Http::post('http://localhost:9090/api/mq/send', $body);

        dd($response->status(), $response->json());
    } 
}
