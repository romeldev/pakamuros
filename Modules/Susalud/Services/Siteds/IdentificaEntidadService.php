<?php

namespace Modules\Susalud\Services\Siteds;

class IdentificaEntidadService extends TransactionService
{
    protected function getSoapEndpoint(): string
    {
        return 'http://pruebasigeps.sis.gob.pe/wsSIGEPS/wsAcreditacion/SitedsService.svc';
    }

    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getConsultaEntVinculada';
    }

    protected function getTxnCodeRequest(): string
    {
        return '278_CON_ENT_VINC';
    }

    protected function getTxnCodeResponse(): string
    {
        return '278_RES_ENT_VINC';
    }

    protected function getBeanRequest(): array
    {
        return [
            "noTransaccion" => $this->getTxnCodeRequest(),
            "idRemitente" => $this->credentialService->getIpressCode(),
            "idReceptor" => request()->idReceptor,
            "feTransaccion" => now()->format('Ymd'),
            "hoTransaccion" => now()->format('His'),
            "idCorrelativo" => $this->generateCorrelative(),
            "idTransaccion" => "278",
            "tiFinalidad" => "13",
            "caIPRESS" => "2",
            "noIPRESS" => "HOSPITAL GENERAL DE JAÉN",
            "tiDoIPRESS" => "2",
            "nuRucIPRESS" => $this->credentialService->getIpressRuc(),
            "nuControl" => "",
            "nuControlST" => ""
        ];
    }

    protected function getXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        return view('susalud::siteds.identifica_entidad', [
            'coIafa' => request()->idReceptor,
            'txtPeticion' => $x12Request
        ])->render();
    }

    protected function extractDataResponse(string $body): array
    {
        $xml = str_replace('s:', '', $body);
        $xml = simplexml_load_string($xml);
        return (array) $xml->Body->getConsultaEntVinculadaResponse ?? [];
    }

    protected function getBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
