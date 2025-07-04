<?php

namespace Modules\Susalud\Services\Siteds;

use Modules\Susalud\Models\Transaction;

class SolicitaAutorizacionService extends TransactionService
{
    protected function getSoapEndpoint(): string
    {
        return 'http://pruebasigeps.sis.gob.pe/wsSIGEPS/wsAcreditacion/SitedsService.svc?wsdl';
    }

    protected function getSoapAction(): string
    {
        return 'http://www.susalud.gob.pe/ws/siteds/schemas/getNumAutorizacion';
    }

    protected function getTxnCodeRequest(): string
    {
        return Transaction::CODE_271_SOL_AUT;
    }

    protected function getTxnCodeResponse(): string
    {
        return Transaction::CODE_977_RES_AUT;
    }

    protected function buildBeanRequest(): array
    {
        $bean = [
            'noTransaccion' => $this->getTxnCodeRequest(),
            'idRemitente' => $this->credentialService->getIpressCode(),
            'idReceptor' => $this->getPayload('idReceptor'),
            'feTransaccion' => now()->format('Ymd'),
            'hoTransaccion' => now()->format('His'),
            'idCorrelativo' => $this->generateCorrelative(),
            'idTransaccion' => "271",
            'tiFinalidad' => "13",
            'caRemitente' => "2",
            'nuRucRemitente' => $this->credentialService->getIpressRuc(),
            'caReceptor' => "2",
            'coAdmisionista' => "Usuario01", // Usuario que se loguea en el aplicativo de la IPRESS,
            'caPaciente' => "1",

            // Afiliacion
            'apPaternoPaciente' => $this->getPayload('apPaternoPaciente'),
            'noPaciente' => $this->getPayload('noPaciente'),
            'coAfPaciente' => $this->getPayload('coAfPaciente'),
            'apMaternoPaciente' => $this->getPayload('apMaternoPaciente'),
            'coEsPaciente' => $this->getPayload('coEsPaciente'),
            'tiDoPaciente' => $this->getPayload('tiDoPaciente'),
            'nuDoPaciente' => $this->getPayload('nuDoPaciente'),
            'nuIdenEmpleador' => $this->getPayload('nuIdenEmpleador'),
            'nuContratoPaciente' => $this->getPayload('nuContratoPaciente'),
            'nuPoliza' => $this->getPayload('nuPoliza'),
            'nuCertificado' => $this->getPayload('nuCertificado'),
            'coTiPolizaAfiliacion' => $this->getPayload('coTiPolizaAfiliacion'),
            'coProducto' => $this->getPayload('coProducto'),
            'deProducto' => $this->getPayload('deProducto'),
            'nuPlan' => $this->getPayload('nuPlan'),
            'tiPlanSalud' => $this->getPayload('tiPlanSalud'),
            'coMoneda' => $this->getPayload('coMoneda'),
            'coParentesco' => $this->getPayload('coParentesco'),
            'soBeneficio' => $this->getPayload('soBeneficio'),
            'nuSoBeneficio' => $this->getPayload('nuSoBeneficio'),
            'coEspecialidad' => $this->getPayload('coEspecialidad'),
            'feNacimiento' => $this->getPayload('feNacimiento'),
            'genero' => $this->getPayload('genero'),
            'esMarital' => $this->getPayload('esMarital'),
            'feIniVigencia' => $this->getPayload('feIniVigencia'),
            'feFinVigencia' => $this->getPayload('feFinVigencia'),

            // Accidente
            'esCobertura' => $this->getPayload('esCobertura'),
            'nuDecAccidente' => $this->getPayload('nuDecAccidente'),
            'idInfAccidente' => $this->getPayload('idInfAccidente'),
            'deTiAccidente' => $this->getPayload('deTiAccidente'),
            'feAfiliacion' => $this->getPayload('feAfiliacion'),
            'feOcuAccidente' => $this->getPayload('feOcuAccidente'),

            // derivación de farmacia
            'nuAtencion' => $this->getPayload('nuAtencion'),
            'idDerFarmacia' => $this->getPayload('idDerFarmacia'),
            'tiProducto' => $this->getPayload('tiProducto'),
            'deProductoDeFarmacia' => $this->getPayload('deProductoDeFarmacia'),
            'feAtencion' => $this->getPayload('feAtencion'),

            // Cobertura
            'nuCobertura' => $this->getPayload('nuCobertura'),
            'obsCobertura' => $this->getPayload('obsCobertura'),
            'msgObs' => $this->getPayload('msgObs'),
            'msgConEspeciales' => $this->getPayload('msgConEspeciales'),
            
            // Contratante
            'caContratante' => $this->getPayload('caContratante'), 
            'noPaContratante' => $this->getPayload('noPaContratante'), 
            'noContratante' => $this->getPayload('noContratante'), 
            'noMaContratante' => $this->getPayload('noMaContratante'), 
            'tiDoContratante' => $this->getPayload('tiDoContratante'), 
            'idReContratante' => $this->getPayload('idReContratante'), 
            'coReContratante' => $this->getPayload('coReContratante'), 

            // Titular
            'caTitular' => $this->getPayload('caTitular'),
            'noPaTitular' => $this->getPayload('noPaTitular'),
            'noTitular' => $this->getPayload('noTitular'),
            'coAfTitular' => $this->getPayload('coAfTitular'),
            'noMaTitular' => $this->getPayload('noMaTitular'),
            'tiDoTitular' => $this->getPayload('tiDoTitular'),
            'idReTitular' => $this->getPayload('idReTitular'),
            'nuDoTitular' => $this->getPayload('nuDoTitular'),
            'feIncTitular' => $this->getPayload('feIncTitular'),
        
            // Coberturas/PreExistencias
            'nuCobPreExistencia' => $this->getPayload('nuCobPreExistencia'),
            'beMaxInicial' => $this->getPayload('beMaxInicial'),
            'canServicio' => $this->getPayload('canServicio'),
            'idDeProducto' => $this->getPayload('idDeProducto'),
            'coTiCobertura' => $this->getPayload('coTiCobertura'),
            'coSubTiCobertura' => $this->getPayload('coSubTiCobertura'),
            'msgObsPre' => $this->getPayload('msgObsPre'),
            'msgConEspecialesPre' => $this->getPayload('msgConEspecialesPre'),
            'coTiMoneda' => $this->getPayload('coTiMoneda'),
            'coPagoFijo' => $this->getPayload('coPagoFijo'),
            'coCalServicio' => $this->getPayload('coCalServicio'),
            'canCalServicio' => $this->getPayload('canCalServicio'),
            'coPagoVariable' => $this->getPayload('coPagoVariable'),
            'flagCG' => $this->getPayload('flagCG'),
            'deflagCG' => $this->getPayload('deflagCG'),
            'feFinCarencia' => $this->getPayload('feFinCarencia'),
            'feFinEspera' => $this->getPayload('feFinEspera'),

            'inSolAutProEsp271Detalle' => [
                [
                    'coInProcedimiento' => "",
                    'coTiProConAmbulatoria' => "",
                    'nuPlanConAmbulatoria' => "",
                    'imDeducible' => "",
                    'poConAmbulatoria' => "",
                    'frConAmbulatoria' => "",
                    'geConAmbulatoria' => "",
                    'caConAmbulatoria' => "",
                    'msgConAmbulatoria' => "",
                ],
            ],

            'inSolAutTieEsp271Detalle' => [
                [
                    'coTiEspera' => "TE",
                    'idTiEspera' => "",
                    'deTiEspera' => "",
                    'feFinVigenciaTiEspera' => "",
                    'msgTiEspera' => "",
                ],
            ],

            'inSolAutExeCar271Detalle' => [
                [
                    'coExCarencia' => "CA",
                    'idExCarencia' => "",
                    'deExCarencia' => "",
                    'msgExCarencia' => "",
                ],
            ],

            'inSolAut271Detalle' => [
                [
                    'cie10Restricciones' => "",
                    'idRestricciones' => "",
                    'obsRestricciones' => "",
                    'deRestricciones' => "",
                    'msgRestricciones' => "",
                    'monTopeRestricciones' => "",
                    'feFinEsperaRestricciones' => "",
                ],
            ],

            // Regafi
            'caRegafi' => $this->getPayload('caRegafi'),
            'noPaRegafi' => $this->getPayload('noPaRegafi'),
            'noRegafi' => $this->getPayload('noRegafi'),
            'coAfRegafi' => $this->getPayload('coAfRegafi'),
            'noMaRegafi' => $this->getPayload('noMaRegafi'),
            'tiDoRegafi' => $this->getPayload('tiDoRegafi'),
            'idReRegafi' => $this->getPayload('idReRegafi'),
            'nuDoRegafi' => $this->getPayload('nuDoRegafi'),
            'feNaRegafi' => $this->getPayload('feNaRegafi'),
            'geRegafi' => $this->getPayload('geRegafi'),
            'coPaisRegafi' => $this->getPayload('coPaisRegafi'),
        ];
        // die(json_encode($bean, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        // dd([
        //     'afiliacion' => [
        //         'apPaternoPaciente' => $bean['apPaternoPaciente'],
        //         'noPaciente' => $bean['noPaciente'],
        //         'coAfPaciente' => $bean['coAfPaciente'],
        //         'apMaternoPaciente' => $bean['apMaternoPaciente'],
        //         'coEsPaciente' => $bean['coEsPaciente'],
        //         'tiDoPaciente' => $bean['tiDoPaciente'],
        //         'nuDoPaciente' => $bean['nuDoPaciente'],
        //         'nuIdenEmpleador' => $bean['nuIdenEmpleador'],
        //         'nuContratoPaciente' => $bean['nuContratoPaciente'],
        //         'nuPoliza' => $bean['nuPoliza'],
        //         'nuCertificado' => $bean['nuCertificado'],
        //         'coTiPolizaAfiliacion' => $bean['coTiPolizaAfiliacion'],
        //         'coProducto' => $bean['coProducto'],
        //         'deProducto' => $bean['deProducto'],
        //         'nuPlan' => $bean['nuPlan'],
        //         'tiPlanSalud' => $bean['tiPlanSalud'],
        //         'coMoneda' => $bean['coMoneda'],
        //         'coParentesco' => $bean['coParentesco'],
        //         'soBeneficio' => $bean['soBeneficio'],
        //         'nuSoBeneficio' => $bean['nuSoBeneficio'],
        //         'coEspecialidad' => $bean['coEspecialidad'],
        //         'feNacimiento' => $bean['feNacimiento'],
        //         'genero' => $bean['genero'],
        //         'esMarital' => $bean['esMarital'],
        //         'feIniVigencia' => $bean['feIniVigencia'],
        //         'feFinVigencia' => $bean['feFinVigencia']
        //     ],
        //     'accidente' => [
        //         'esCobertura' => $bean['esCobertura'],
        //         'nuDecAccidente' => $bean['nuDecAccidente'],
        //         'idInfAccidente' => $bean['idInfAccidente'],
        //         'deTiAccidente' => $bean['deTiAccidente'],
        //         'feAfiliacion' => $bean['feAfiliacion'],
        //         'feOcuAccidente' => $bean['feOcuAccidente'],
        //     ],
        //     'cobertura' =>[
        //         'nuCobertura' => $bean['nuCobertura'],
        //         'obsCobertura' => $bean['obsCobertura'],
        //         'msgObs' => $bean['msgObs'],
        //         'msgConEspeciales' => $bean['msgConEspeciales'],
        //     ],
        //     'titular' => [
        //         'caTitular' => $bean['caTitular'],
        //         'noPaTitular' => $bean['noPaTitular'],
        //         'noTitular' => $bean['noTitular'],
        //         'coAfTitular' => $bean['coAfTitular'],
        //         'noMaTitular' => $bean['noMaTitular'],
        //         'tiDoTitular' => $bean['tiDoTitular'],
        //         'idReTitular' => $bean['idReTitular'],
        //         'nuDoTitular' => $bean['nuDoTitular'],
        //         'feIncTitular' => $bean['feIncTitular'],
        //     ],
        //     'contratante' => [
        //         'caContratante' => $bean['caContratante'],
        //         'noPaContratante' => $bean['noPaContratante'],
        //         'noContratante' => $bean['noContratante'],
        //         'noMaContratante' => $bean['noMaContratante'],
        //         'tiDoContratante' => $bean['tiDoContratante'],
        //         'idReContratante' => $bean['idReContratante'],
        //         'coReContratante' => $bean['coReContratante'],
        //     ]
        // ]);

        return $bean;
    }

    protected function buildXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        $view = view('susalud::siteds.solicita_autorizacion', [
            'txNombre' => $this->getTxnCodeRequest(),
            'coIafa' => $this->getPayload('idReceptor'),
            'txPeticion' => $x12Request,
        ])->render();
        return $view;
    }

    protected function extractDataResponse(string $body): array
    {
        $xml = str_replace(['s:'], '', $body);
        $xml = simplexml_load_string($xml);
        $data = (array) $xml->Body->getNumAutorizacionResponse ?? [];
        return $data;
    }

    protected function buildBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
