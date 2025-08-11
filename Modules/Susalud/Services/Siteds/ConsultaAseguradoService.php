<?php

namespace Modules\Susalud\Services\Siteds;

use Modules\Susalud\Models\Transaccion;

class ConsultaAseguradoService extends TransactionService
{
    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getConsultaAsegNom';
    }

    protected function getTxnCodeRequest(): string
    {
        return Transaccion::CODE_270_CON_ASE;
    }

    protected function getTxnCodeResponse(): string
    {
        return Transaccion::CODE_271_CON_NOM;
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
            'txRequest' => 'CN',
            'caReceptor' => '2',
            'caPaciente' => '1',
            'apPaternoPaciente' => $this->getPayload('apPaternoPaciente'),
            'noPaciente' => $this->getPayload('noPaciente'),
            'coAfPaciente' => '',
            'apMaternoPaciente' => $this->getPayload('apMaternoPaciente'),
            'tiDocumento' => $this->getPayload('tiDocumento'),
            'nuDocumento' => $this->getPayload('nuDocumento'),
            'coProducto' => '',
            'deProducto' => '',
            'coInProducto' => '',
            'nuCobertura' => '',
            'deCobertura' => '',
            'caServicio' => '',
            'coCalservicio' => '',
            'beMaxInicial' => '',
            'coTiCobertura' => '',
            'coSuTiCobertura' => '',
            'coAplicativoTx' => '',
            'coEspecialidad' => '',
            'coParentesco' => '',
            'nuPlan' => '',
            'nuAutOrigen' => '',
            'tiAccidente' => '',
            'feAccidente' => '',
            'tiCaContratante' => '',
            'noPaContratante' => '',
            'noContratante' => '',
            'noMaContratante' => '',
            'tiDoContratante' => '',
            'idReContratante' => '',
            'coReContratante' => '',
            'nuControl' => '',
            'nuControlST' => '',
        ];
        // dd($bean);
        return $bean;
    }

    protected function buildXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        $view = view('susalud::siteds.consulta_asegurado', [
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
        $data = (array) $xml->Body->getConsultaAsegNomResponse ?? [];
        return $data;
    }

    protected function buildBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
