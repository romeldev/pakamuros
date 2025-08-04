<?php

namespace Modules\Susalud\Services\Siteds;

use Illuminate\Support\Facades\Http;
use Modules\Susalud\Models\Transaccion;

class RegistraLogService extends TransactionService
{
    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getConsultaAsegCod';
    }

    protected function getTxnCodeRequest(): string
    {
        return Transaccion::CODE_271_LOGACRE_INSERT;
    }

    protected function getTxnCodeResponse(): string
    {
        return '';
    }


    public function fetch(string $endpoint, string $soapAction, string $xmlBody)
    {
        $data = [
            'host' => param('SUSALUD.LOGACRE_MQ_HOST'),
            'port' => param('SUSALUD.LOGACRE_MQ_PORT'),
            'queueManager' => param('SUSALUD.LOGACRE_MQ_MANAGER'),
            'channel' => param('SUSALUD.LOGACRE_MQ_CHANNEL'),
            'inputQueue' => param('SUSALUD.LOGACRE_MQ_QUEUE_IN'),
            'outputQueue' => param('SUSALUD.LOGACRE_MQ_QUEUE_OUT'),
            'message' => $xmlBody,
        ];
        // $data = [
        //     'host' => "app3.susalud.gob.pe",
        //     'port' => "1430",
        //     'queueManager' => "QM.999.998.AC",
        //     'channel' => "CH.SUSALUD.IPRESS_LA",
        //     'inputQueue' => "QL.995.AC.002.3.IN",
        //     'outputQueue' => "QL.995.AC.002.3.OUT",
        //     'message' => $xmlBody,
        // ];
        // dd($data);
        $response = Http::post('http://localhost:9090/api/susalud/mq/send', $data);
        // dd($response->status(), $response->body());
        return $response;
    }

    protected function buildBeanRequest(): array
    {
        $bean = [
            // 'noTransaccion' => $this->getTxnCodeRequest(),
            'noTransaccion' => '271_LOG_ACRE_INSERT',
            'idRemitente' => $this->credentialService->getIpressCode(),
            'idReceptor' => $this->getPayload('idReceptor'),
            'feTransaccion' => now()->format('Ymd'),
            'hoTransaccion' => now()->format('His'),
            'idCorrelativo' => $this->getCorrelative(),
            'idTransaccion' => '271',
            'tiFinalidad' => '13',
            'caRemitente' => '2',
            'nuRucRemitente' => $this->credentialService->getIpressRuc(),
            'caReceptor' => '2',
            'caPaciente' => '1',

            'apPaternoPaciente' => $this->getPayload('apPaternoPaciente'),
            'noPaciente' => $this->getPayload('noPaciente'),
            'coAfPaciente' => $this->getPayload('coAfPaciente'),
            'apMaternoPaciente' => $this->getPayload('apMaternoPaciente'),
            'coEsPaciente' => $this->getPayload('coEsPaciente'),
            'tiDoPaciente' => $this->getPayload('tiDoPaciente'),
            'nuDoPaciente' => $this->getPayload('nuDoPaciente'),
            'nuContratoPaciente' => $this->getPayload('nuContratoPaciente'),
            'coTiPolizaAfiliacion' => $this->getPayload('coTiPolizaAfiliacion'),
            'coProducto' => $this->getPayload('coProducto'),
            'nuPlan' => $this->getPayload('nuPlan'),
            'coParentesco' => $this->getPayload('coParentesco'),
            'feNacimiento' => $this->getPayload('feNacimiento'),
            'genero' => $this->getPayload('genero'),
            'feIniVigencia' => $this->getPayload('feIniVigencia'),
            'nuCobertura' => $this->getPayload('nuCobertura'),
            'deCobertura' => $this->getPayload('deCobertura'),
            'caContratante' => $this->getPayload('caContratante'),
            'tiDoContratante' => $this->getPayload('tiDoContratante'),
            'idReContratante' => $this->getPayload('idReContratante'),
            'rucContratante' => $this->getPayload('rucContratante'),
            'coAfiliadoTitular' => $this->getPayload('coAfiliadoTitular'),
            'caResponsableAut' => $this->getPayload('caResponsableAut'),
            'noPaResponsableAut' => $this->getPayload('noPaResponsableAut'),
            'noResponsableAut' => $this->getPayload('noResponsableAut'),
            'noMaResponsableAut' => $this->getPayload('noMaResponsableAut'),
            'tiDoResponsableAut' => $this->getPayload('tiDoResponsableAut'),
            'nuDoResponsableAut' => $this->getPayload('nuDoResponsableAut'),
            'nuAutorizacion' => $this->getPayload('nuAutorizacion'),
            'feHoAutorizacion' => $this->getPayload('feHoAutorizacion'),
            'beMaxInicial' => $this->getPayload('beMaxInicial'),
            'coPagoFijo' => $this->getPayload('coPagoFijo'),
            'coPagoVariable' => $this->getPayload('coPagoVariable'),
            'flagCartaGarantia' => $this->getPayload('flagCartaGarantia'),
            'deFlagCartaGarantia' => $this->getPayload('deFlagCartaGarantia'),
            'nuControl' => '',
            'nuControlST' => '',
        ];
        // dd($bean);
        return $bean;
    }

    protected function buildXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        $view = view('susalud::siteds.registra_acreditacion', [
            'txNombre' => $this->getTxnCodeRequest(),
            'codRemitente' => $this->getPayload('idRemitente'),
            'txPeticion' => $x12Request,
        ])->render();
        // dd($view);
        return $view;
    }

    protected function extractDataResponse(string $body): array
    {
        // retorna json string
        $json = json_decode($body, true);
        $body = $json['data'] ?? '';
        // dd($body);
        $xml = str_replace(['s:', 'NS1:'], '', $body);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml ?? [];
        // dd($data);
        return $data;
    }

    protected function buildBeanResponse(array $data): array
    {
        return [];
    }
}
