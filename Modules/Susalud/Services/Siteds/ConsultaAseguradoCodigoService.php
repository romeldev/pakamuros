<?php

namespace Modules\Susalud\Services\Siteds;

class ConsultaAseguradoCodigoService extends TransactionService
{
    protected function getSoapEndpoint(): string
    {
        return 'http://pruebasigeps.sis.gob.pe/wsSIGEPS/wsAcreditacion/SitedsService.svc?wsdl';
    }

    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getConsultaAsegCod';
    }

    protected function getTxnCodeRequest(): string
    {
        return '270_CON_ASE';
    }

    protected function getTxnCodeResponse(): string
    {
        return '271_CON_COD';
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
            'txRequest' => 'CC',
            'caReceptor' => '2',
            'caPaciente' => '1',
            'apPaternoPaciente' => $request->apPaternoPaciente?? '',
            'noPaciente' => $request->noPaciente?? '',
            'coAfPaciente' => $request->coAfPaciente?? '',
            'apMaternoPaciente' => $request->apMaternoPaciente?? '',
            'tiDocumento' => $request->tiDocumento?? '',
            'nuDocumento' => $request->nuDocumento?? '',
            'coProducto' => $request->coProducto?? '',
            'deProducto' => $request->deProducto?? '',
            'coInProducto' => $request->coInProducto?? '',
            'nuCobertura' => $request->nuCobertura?? '',
            'deCobertura' => $request->deCobertura?? '',
            'caServicio' => $request->caServicio?? '',
            'coCalservicio' => $request->coCalservicio?? '',
            'beMaxInicial' => $request->beMaxInicial?? '',
            'coTiCobertura' => $request->coTiCobertura?? '',
            'coSuTiCobertura' => $request->coSuTiCobertura?? '',
            'coAplicativoTx' => $request->coAplicativoTx?? '',
            'coEspecialidad' => $request->coEspecialidad?? '',
            'coParentesco' => $request->coParentesco?? '',
            'nuPlan' => $request->nuPlan?? '',
            'nuAutOrigen' => $request->nuAutOrigen?? '',
            'tiAccidente' => $request->tiAccidente?? '',
            'feAccidente' => $request->feAccidente?? '',
            'tiCaContratante' => $request->tiCaContratante?? '',
            'noPaContratante' => $request->noPaContratante?? '',
            'noContratante' => $request->noContratante?? '',
            'noMaContratante' => $request->noMaContratante?? '',
            'tiDoContratante' => $request->tiDoContratante?? '',
            'idReContratante' => $request->idReContratante?? '',
            'coReContratante' => $request->coReContratante?? '',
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
        $view = view('susalud::siteds.consulta_asegurado_codigo', [
            'txNombre' => $this->getTxnCodeRequest(),
            'coIafa' => request()->idReceptor,
            'txPeticion' => $x12Request,
        ])->render();
        return $view;
    }

    protected function extractDataResponse(string $body): array
    {
        $xml = str_replace(['s:'], '', $body);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml->Body->getConsultaAsegCodResponse ?? [];
        return $data;
    }

    protected function getBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
