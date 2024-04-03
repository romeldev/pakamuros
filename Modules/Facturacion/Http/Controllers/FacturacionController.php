<?php

namespace Modules\Facturacion\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use GuzzleHttp\Client;
use Modules\Facturacion\Models\Core\Api\AuthApi;
use Modules\Facturacion\Models\Core\Api\ConsultaApi;
use Modules\Facturacion\Models\Core\CpeFilter;
use Modules\Facturacion\Models\Core\Helpers\Configuration;

class FacturacionController extends Controller
{


    public function getValidate(Request $request){
        $codigo = $request->codigo;
        $serie = $request->serie;
        $numero = $request->numero;
        $emision = $request->emision;
        $total = $request->total;

        $rucAuth = '20230089630';
        $client = new Client();
        $apiInstance = new AuthApi($client);
        $result = $apiInstance->getToken(
            'client_credentials',
            'https://api.sunat.gob.pe/v1/contribuyente/contribuyentes',
        '20230089630H6JFACT1',
        'H6JFACT1');
        $token = $result->getAccessToken();

        $config = Configuration::getDefaultConfiguration()
                    ->setAccessToken($token);

        $cpeInstance = new ConsultaApi(
            $client,
            $config->setHost($config->getHostFromSettings(1))
        );

        $filter = new CpeFilter();
        $filter
            ->setNumRuc('20230089630')
            ->setCodComp('01')
            ->setNumeroSerie('E001')
            ->setNumero('5')
            ->setFechaEmision('20/10/2020')
            ->setMonto('100.00');

        $result = $cpeInstance->consultarCpe($rucAuth, $filter);
        dd($result->getSuccess());

        $this->assertTrue($result->getSuccess());

        return response()->json($request->all());
    }
}
