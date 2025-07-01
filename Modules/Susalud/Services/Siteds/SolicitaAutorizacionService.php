<?php

namespace Modules\Susalud\Services\Siteds;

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
        return '271_SOL_AUT';
    }

    protected function getTxnCodeResponse(): string
    {
        return '977_RES_AUT';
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
            'idTransaccion' => "271",
            'tiFinalidad' => "13",
            'caRemitente' => "2",
            'nuRucRemitente' => $this->credentialService->getIpressRuc(),
            'caReceptor' => "2",
            'coAdmisionista' => "Usuario01", // Usuario que se loguea en el aplicativo de la IPRESS,
            'caPaciente' => "1",

            // Afiliacion
            'apPaternoPaciente' => "CUYUBAMBA",
            'noPaciente' => "BEDDY OFELIA",
            'coAfPaciente' => "2-40780091",
            'apMaternoPaciente' => "HUARINGA",
            'coEsPaciente' => "1", // VIGENTE
            'tiDoPaciente' => "1", // DNI
            'nuDoPaciente' => "40780091", // NRO DNI
            'nuIdenEmpleador' => "40780091", // RUC o DNI del contratante
            'nuContratoPaciente' => "2-40780091", // COntrato
            'nuPoliza' => "", // Poliza
            'nuCertificado' => "",
            'coTiPolizaAfiliacion' => "1", // Tipo de afiliación - Ver tabla
            'coProducto' => "01",
            'deProducto' => "SIS GRATUITO",
            'nuPlan' => "2-40780091",
            'tiPlanSalud' => "2", // Tipo plan de salud - Ver tabla
            'coMoneda' => "1", // Soles
            'coParentesco' => "1", // TIPO FILIACIÓN - ver tabla
            'soBeneficio' => "S",
            'nuSoBeneficio' => "",
            'coEspecialidad' => "",
            'feNacimiento' => "19791213",
            'genero' => "1",
            'esMarital' => "1",
            'feIniVigencia' => "20100812",
            'feFinVigencia' => "",

            // Accidente
            'esCobertura' => "1",
            'nuDecAccidente' => "",
            'idInfAccidente' => "",
            'deTiAccidente' => "",
            'feAfiliacion' => "",
            'feOcuAccidente' => "",

            // derivación de farmacia
            'nuAtencion' => "",
            'idDerFarmacia' => "",
            'tiProducto' => "",
            'deProductoDeFarmacia' => "",
            'feAtencion' => "",

            // Cobertura
            'nuCobertura' => "8",
            'obsCobertura' => "",
            'msgObs' => "",
            'msgConEspeciales' => "",
            
            // Contratante
            'caContratante' => "1",
            'noPaContratante' => "CUYUBAMBA",
            'noContratante' => "BEDDY OFELIA",
            'noMaContratante' => "HUARINGA",
            'tiDoContratante' => "1", // DNI u otro
            'idReContratante' => "XX5",
            'coReContratante' => "40780091", // Nro de DNI u otro

            // Titular
            'caTitular' => "1",
            'noPaTitular' => "CUYUBAMBA",
            'noTitular' => "BEDDY OFELIA",
            'coAfTitular' => "2-40780091",
            'noMaTitular' => "HUARINGA",
            'tiDoTitular' => "1",
            'idReTitular' => "XX5",
            'nuDoTitular' => "40780091",
            'feIncTitular' => "20100812", // FECHA AFILIACIÓN
        
            // Coberturas/PreExistencias
            'nuCobPreExistencia' => "8",
            'beMaxInicial' => "99999", // REVISAR METODO ANTERIOR
            'canServicio' => "",
            'idDeProducto' => "1",
            'coTiCobertura' => "8",
            'coSubTiCobertura' => "P01",
            'msgObsPre' => "",
            'msgConEspecialesPre' => "",
            'coTiMoneda' => "1",
            'coPagoFijo' => "0",
            'coCalServicio' => "01", // ver tabla
            'canCalServicio' => "0",
            'coPagoVariable' => "100",
            'flagCG' => "0",
            'deflagCG' => "",
            'feFinCarencia' => "",
            'feFinEspera' => "",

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
                    'cIE10Restricciones' => "",
                    'idRestricciones' => "",
                    'obsRestricciones' => "",
                    'deRestricciones' => "",
                    'msgRestricciones' => "",
                    'monTopeRestricciones' => "",
                    'feFinEsperaRestricciones' => "",
                ],
            ],

            // Regafi
            'caRegafi' => "1",
            'noPaRegafi' => "",
            'noRegafi' => "",
            'coAfRegafi' => "",
            'noMaRegafi' => "",
            'tiDoRegafi' => "",
            'idReRegafi' => "XX5",
            'nuDoRegafi' => "",
            'feNaRegafi' => "",
            'geRegafi' => "",
            'coPaisRegafi' => "",
        ];
        // dd($bean);
        return $bean;
    }

    protected function getXmlRequest(): string
    {
        $x12Request = $this->x12Service->encode($this->getTxnCodeRequest(), $this->getBeanRequest());
        // dd($x12Request);
        $view = view('susalud::siteds.solicita_autorizacion', [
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
        $data = (array) $xml->Body->getNumAutorizacionResponse ?? [];
        return $data;
    }

    protected function getBeanResponse(array $data): array
    {
        $x12Response = $data['txRespuesta'] ?? null;
        return $this->x12Service->decode($this->getTxnCodeResponse(), $x12Response);
    }
}
