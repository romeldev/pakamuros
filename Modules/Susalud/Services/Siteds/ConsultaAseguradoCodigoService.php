<?php

namespace Modules\Susalud\Services\Siteds;

use Modules\Susalud\Models\Transaccion;
class ConsultaAseguradoCodigoService extends TransactionService
{
    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getConsultaAsegCod';
    }

    protected function getTxnCodeRequest(): string
    {
        return Transaccion::CODE_270_CON_ASE;
    }

    protected function getTxnCodeResponse(): string
    {
        return Transaccion::CODE_271_CON_COD;
    }

    protected function buildBeanRequest(): array
    {
        $bean = [
            'noTransaccion' => $this->getTxnCodeRequest(),
            'idRemitente' => $this->credentialService->getIpressCode(),
            'idReceptor' => $this->getPayload('idReceptor'),
            'feTransaccion' => now()->format('Ymd'),
            'hoTransaccion' => now()->format('His'),
            'idCorrelativo' => $this->getCorrelative(),
            'idTransaccion' => '270',
            'tiFinalidad' => '13',
            'caRemitente' => '2',
            'nuRucRemitente' => $this->credentialService->getIpressRuc(),
            'txRequest' => 'CC',
            'caReceptor' => '2',
            'caPaciente' => '1',
            'apPaternoPaciente' => $this->getPayload('apPaternoPaciente'),
            'noPaciente' => $this->getPayload('noPaciente'),
            'coAfPaciente' => $this->getPayload('coAfPaciente'),
            'apMaternoPaciente' => $this->getPayload('apMaternoPaciente'),
            'tiDocumento' => $this->getPayload('tiDocumento'),
            'nuDocumento' => $this->getPayload('nuDocumento'),
            'coProducto' => $this->getPayload('coProducto'),
            'deProducto' => $this->getPayload('deProducto'),
            'coInProducto' => $this->getPayload('coInProducto'),
            'nuCobertura' => $this->getPayload('nuCobertura'),
            'deCobertura' => $this->getPayload('deCobertura'),
            'caServicio' => $this->getPayload('caServicio'),
            'coCalservicio' => $this->getPayload('coCalservicio'),
            'beMaxInicial' => $this->getPayload('beMaxInicial'),
            'coTiCobertura' => $this->getPayload('coTiCobertura'),
            'coSuTiCobertura' => $this->getPayload('coSuTiCobertura'),
            'coAplicativoTx' => $this->getPayload('coAplicativoTx'),
            'coEspecialidad' => $this->getPayload('coEspecialidad'),
            'coParentesco' => $this->getPayload('coParentesco'),
            'nuPlan' => $this->getPayload('nuPlan'),
            'nuAutOrigen' => $this->getPayload('nuAutOrigen'),
            'tiAccidente' => $this->getPayload('tiAccidente'),
            'feAccidente' => $this->getPayload('feAccidente'),
            'tiCaContratante' => $this->getPayload('tiCaContratante'),
            'noPaContratante' => $this->getPayload('noPaContratante'),
            'noContratante' => $this->getPayload('noContratante'),
            'noMaContratante' => $this->getPayload('noMaContratante'),
            'tiDoContratante' => $this->getPayload('tiDoContratante'),
            'idReContratante' => $this->getPayload('idReContratante'),
            'coReContratante' => $this->getPayload('coReContratante'),
            'nuControl' => '',
            'nuControlST' => '',
        ];
        // dd($bean);
        return $bean;
    }

    protected function buildXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        $view = view('susalud::siteds.consulta_asegurado_codigo', [
            'txNombre' => $this->getTxnCodeRequest(),
            'coIafa' => $this->getPayload('idReceptor'),
            'txPeticion' => $x12Request,
        ])->render();

        // dd($view);
        return $view;
    }

    protected function extractDataResponse(string $body): array
    {
        $xml = str_replace(['s:'], '', $body);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml->Body->getConsultaAsegCodResponse ?? [];
        // dd($data);
        return $data;
    }

    protected function buildBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
