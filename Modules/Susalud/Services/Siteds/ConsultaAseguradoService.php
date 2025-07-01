<?php

namespace Modules\Susalud\Services\Siteds;

class ConsultaAseguradoService extends TransactionService
{
    protected function getSoapEndpoint(): string
    {
        return 'http://pruebasigeps.sis.gob.pe/wsSIGEPS/wsAcreditacion/SitedsService.svc?wsdl';
    }

    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getConsultaAsegNom';
    }

    protected function getTxnCodeRequest(): string
    {
        return '270_CON_ASE';
    }

    protected function getTxnCodeResponse(): string
    {
        return '271_CON_NOM';
    }

    protected function getBeanRequest(): array
    {
        $request = request();
        $bean = [
            'noTransaccion' => $this->getTxnCodeRequest(),
            'idRemitente' => $this->credentialService->getIpressCode(),
            'idReceptor' => $request->idReceptor,
            'feTransaccion' => now()->format('Ymd'),
            'hoTransaccion' => now()->format('His'),
            'idCorrelativo' => $this->generateCorrelative(),
            'idTransaccion' => '270',
            'tiFinalidad' => '13',
            'caRemitente' => '2',
            'nuRucRemitente' => $this->credentialService->getIpressRuc(),
            'txRequest' => 'CN',
            'caReceptor' => '2',
            'caPaciente' => '1',
            'apPaternoPaciente' => $request->apPaternoPaciente?? '',
            'noPaciente' => $request->noPaciente?? '',
            'coAfPaciente' => '',
            'apMaternoPaciente' => $request->apMaternoPaciente?? '',
            'tiDocumento' => $request->tiDocumento?? '',
            'nuDocumento' => $request->nuDocumento?? '',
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

    protected function getXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        // dd($x12Request);
        $view = view('susalud::siteds.consulta_asegurado', [
            'txNombre' => $this->getTxnCodeRequest(),
            'coIafa' => request()->idReceptor,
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

    protected function getBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
