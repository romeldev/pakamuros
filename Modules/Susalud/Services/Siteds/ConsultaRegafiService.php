<?php

namespace Modules\Susalud\Services\Siteds;

use Modules\Susalud\Models\Transaction;

class ConsultaRegafiService extends TransactionService
{
    protected function getSoapEndpoint(): string
    {
        return 'http://app26.susalud.gob.pe:8081/path/to/ServiceAcreditacionWs?wsdl';
    }

    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ServiceAcreditacion/busquedaDatosAsegurado';
    }

    protected function getTxnCodeRequest(): string
    {
        return Transaction::CODE_270_REGAFI;
    }

    protected function getTxnCodeResponse(): string
    {
        return Transaction::CODE_271_REGAFI;
    }

    protected function buildBeanRequest(): array
    {
        $bean = [
            'noTransaccion' => $this->getTxnCodeRequest(),
            'idRemitente' => $this->credentialService->getIpressCode(),
            'idReceptor' => $this->credentialService->getSusaludCode(),
            'feTransaccion' => now()->format('Ymd'),
            'hoTransaccion' => now()->format('His'),
            'idCorrelativo' => $this->generateCorrelative(),
            'idTransaccion' => '270',
            'tiFinalidad' => '13',
            'caRemitente' => '2',
            'nuRucRemitente' => $this->credentialService->getIpressCode(),
            'caReceptor' => '2',
            'caPaciente' => '1',
            'apPaternoPaciente' => $this->getPayload('apPaternoPaciente'),
            'noPaciente' => $this->getPayload('noPaciente'),
            'apMaternoPaciente' => $this->getPayload('apMaternoPaciente'),
            'tiDocumento' => $this->getPayload('tiDocumento'),
            'nuDocumento' => $this->getPayload('nuDocumento'),
            'nuControl' => '',
            'nuControlST' => '',
        ];

        return $bean;
    }

    protected function buildXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        $view = view('susalud::siteds.consulta_seguros', [
            'username' => $this->credentialService->getSitedsUsername(),
            'password' => $this->credentialService->getSitedsPassword(),
            'created' => '2025-06-24T16:08:38Z',
            'txNombre' => $this->getTxnCodeRequest(),
            'coRemitente' => $this->credentialService->getIpressCode(),
            'txPeticion' => $x12Request
        ])->render();

        return $view;
    }

    protected function extractDataResponse(string $xml): array
    {
        $xml = str_replace(['soapenv:', 'NS1:'], '', $xml);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml->Body->busquedaDatosAseguradoResponse ?? [];
        return $data;
    }

    protected function buildBeanResponse(array $data): array
    {
        // dd($data);
        $x12Response = $data['txRespuesta'] ?? null;

        if (!$x12Response) { // TODO: 41070414 este documento responde con  0000  pero no trae ningun dato 
            return [];
        }

        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
