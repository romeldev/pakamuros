<?php

namespace Modules\Susalud\Services\Siteds;

class ConsultaSegurosService extends TransactionService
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
        return '270_REGAFI';
    }

    protected function getTxnCodeResponse(): string
    {
        return '271_REGAFI';
    }

    protected function getBeanRequest(): array
    {
        $request = request();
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
            'apPaternoPaciente' => $request->apPaternoPaciente?? '',
            'noPaciente' => $request->noPaciente?? '',
            'apMaternoPaciente' => $request->apMaternoPaciente?? '',
            'tiDocumento' => $request->tiDocumento?? '',
            'nuDocumento' => $request->nuDocumento?? '',
            'nuControl' => '',
            'nuControlST' => '',
        ];
        return $bean;
    }

    protected function getXmlRequest(): string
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

    protected function extractDataResponse(string $body): array
    {
        $xml = str_replace(['soapenv:', 'NS1:'], '', $body);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml->Body->busquedaDatosAseguradoResponse ?? [];
        return $data;
    }

    protected function getBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
