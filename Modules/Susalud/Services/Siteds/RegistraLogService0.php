<?php

namespace Modules\Susalud\Services\Siteds;

use Modules\Susalud\Http\Requests\RegistraLogRequest;

use Illuminate\Support\Facades\Http;

class RegistraLogService0
{
    protected X12Service $x12Service;
    protected CredentialService $credentialService;

    public function __construct(
        X12Service $x12Service,
        CredentialService $credentialService
    ) {
        $this->x12Service = $x12Service;
        $this->credentialService = $credentialService;
    }

    protected function getTxnCodeRequest(): string
    {
        return '271_LOGACRE_INSERT';
    }

    protected function getBeanRequest(): array
    {
        $request = request();
        $bean = [
            'noTransaccion' => $this->getTxnCodeRequest(),
            'noTransaccion' => '271_LOG_ACRE_INSERT', // revisar el nombre cambia segun doc
            'idRemitente' => $this->credentialService->getIpressCode(),
            'idReceptor' => $request->idReceptor,
            'feTransaccion' => now()->format('Ymd'),
            'hoTransaccion' => now()->format('His'),
            'idCorrelativo' => "000000001",
            'idTransaccion' => '271',
            'tiFinalidad' => '13',
            'caRemitente' => '2',
            'nuRucRemitente' => $this->credentialService->getIpressRuc(),
            'caReceptor' => '2',
            'caPaciente' => '1',

            'apPaternoPaciente' => $request->apPaternoPaciente?? '',
            'noPaciente' => $request->noPaciente?? '',
            'coAfPaciente' => $request->coAfPaciente?? '',
            'apMaternoPaciente' => $request->apMaternoPaciente?? '',
            'coEsPaciente' => $request->coEsPaciente?? '',
            'tiDoPaciente' => $request->tiDoPaciente?? '',
            'nuDoPaciente' => $request->nuDoPaciente?? '',
            'nuContratoPaciente' => $request->nuContratoPaciente?? '',
            'coTiPolizaAfiliacion' => $request->coTiPolizaAfiliacion?? '',
            'coProducto' => $request->coProducto?? '',
            'nuPlan' => $request->nuPlan?? '',
            'coParentesco' => $request->coParentesco?? '',
            'feNacimiento' => $request->feNacimiento?? '',
            'genero' => $request->genero?? '',
            'feIniVigencia' => $request->feIniVigencia?? '',
            'nuCobertura' => $request->nuCobertura?? '',
            'deCobertura' => $request->deCobertura?? '',
            'caContratante' => $request->caContratante?? '',
            'tiDoContratante' => $request->tiDoContratante?? '',
            'idReContratante' => $request->idReContratante?? '',
            'rucContratante' => $request->rucContratante?? '',
            'coAfiliadoTitular' => $request->coAfiliadoTitular?? '',
            'caResponsableAut' => $request->caResponsableAut?? '',
            'noPaResponsableAut' => $request->noPaResponsableAut?? '',
            'noResponsableAut' => $request->noResponsableAut?? '',
            'noMaResponsableAut' => $request->noMaResponsableAut?? '',
            'tiDoResponsableAut' => $request->tiDoResponsableAut?? '',
            'nuDoResponsableAut' => $request->nuDoResponsableAut?? '',
            'nuAutorizacion' => $request->nuAutorizacion?? '',
            'feHoAutorizacion' => $request->feHoAutorizacion?? '',
            'beMaxInicial' => $request->beMaxInicial?? '',
            'coPagoFijo' => $request->coPagoFijo?? '',
            'coPagoVariable' => $request->coPagoVariable?? '',
            'flagCartaGarantia' => $request->flagCartaGarantia?? '',
            'deFlagCartaGarantia' => $request->deFlagCartaGarantia?? '',
            'nuControl' => '',
            'nuControlST' =>'',
        ];
        return $bean;
    }

    protected function getXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        

        return $x12Request;
    }

    public function send(RegistraLogRequest $request)
    {
        
        $xmlRequest = $this->getXmlRequest();

        $message = $xmlRequest;

        $body = [
            "host" => "app3.susalud.gob.pe",
            "port" => "1430",
            "queueManager" => "QM.999.998.AC",
            "channel" => "CH.SUSALUD.IPRESS_LA",
            "inputQueue" => "QL.995.AC.002.3.IN",
            "outputQueue" => "QL.995.AC.002.3.OUT",
            "message" => $message,
        ];

        $response = Http::post('http://localhost:9090/api/mq/send', $body);

        dd($response->status(), $response->json());

        dd($xmlRequest);
    }

  
}
