<?php

namespace Modules\Susalud\Services\Siteds;

use Modules\Susalud\Models\Transaction;
use Modules\Susalud\Services\CatalogoService;

class IdentificaEntidadService extends TransactionService
{
    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getConsultaEntVinculada';
    }

    protected function getTxnCodeRequest(): string
    {
        return Transaction::CODE_278_CON_ENT_VINC;
    }

    protected function getTxnCodeResponse(): string
    {
        return Transaction::CODE_278_RES_ENT_VINC;
    }

    protected function buildBeanRequest(): array
    {
        return [
            "noTransaccion" => $this->getTxnCodeRequest(),
            "idRemitente" => $this->credentialService->getIpressCode(),
            "idReceptor" => $this->getPayload('idReceptor'),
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

    protected function buildXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        return view('susalud::siteds.identifica_entidad', [
            'coIafa' => $this->getPayload('idReceptor'),
            'txtPeticion' => $x12Request
        ])->render();
    }

    protected function extractDataResponse(string $body): array
    {
        $xml = str_replace('s:', '', $body);
        $xml = simplexml_load_string($xml);
        return (array) $xml->Body->getConsultaEntVinculadaResponse ?? [];
    }

    protected function buildBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
