<?php

namespace Modules\Susalud\Services;

use Carbon\Carbon;
use Exception;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\Siteds\ConsultaAseguradoCodigoService;
use Modules\Susalud\Services\Siteds\ConsultaAseguradoService;
use Modules\Susalud\Services\Siteds\ConsultaPacienteRegafiService;
use Modules\Susalud\Services\Siteds\SolicitaAutorizacionService;

class AutorizacionService
{
    protected AcreditacionService $acreditacionService;
    protected ConsultaAseguradoService $consultaAseguradoService;
    protected ConsultaAseguradoCodigoService $consultaAseguradoCodigoService;
    protected ConsultaPacienteRegafiService $consultaPacienteRegafiService;
    protected SolicitaAutorizacionService $solicitaAutorizacionService;
    protected CatalogoService $catalogoService;

    public function __construct(
        AcreditacionService $acreditacionService,
        ConsultaAseguradoService $consultaAseguradoService,
        ConsultaAseguradoCodigoService $consultaAseguradoCodigoService,
        ConsultaPacienteRegafiService $consultaPacienteRegafiService,
        SolicitaAutorizacionService $solicitaAutorizacionService,
        CatalogoService $catalogoService
    ) {
        $this->acreditacionService = $acreditacionService;
        $this->consultaAseguradoService = $consultaAseguradoService;
        $this->consultaAseguradoCodigoService = $consultaAseguradoCodigoService;
        $this->consultaPacienteRegafiService = $consultaPacienteRegafiService;
        $this->solicitaAutorizacionService = $solicitaAutorizacionService;
        $this->catalogoService = $catalogoService;
    }

    public function generate(Acreditacion $acreditacion)
    {
        try {
            // if ($acreditacion->NRO_AUTORIZACION) {
            //     throw new Exception('La acreditación ya tiene una autorización registrada.');
            // }

            $idReceptor = $acreditacion->CO_ASEGURADORA;

            // 1. consulta asegurado por numero de documento
            $reqAsegurado = [
                'idReceptor' => $idReceptor,
                'tiDocumento' => $acreditacion->ID_TIPO_DOCUMENTO,
                'nuDocumento' => $acreditacion->NRO_DOCUMENTO,
            ];

            $resAsegurado = $this->consultaAseguradoService->send($reqAsegurado, true);

            // obtener el primer detalle con estado activo
            $asegurado = collect($resAsegurado['detalles'] ?? [])->where('coEsPaciente', '1')->first();

            if (!$asegurado) {
                throw new Exception('No se encontró ningun aseguramiento activo.');
            }

            // 2. generate request de solicitud
            $reqSol = $this->buildReqSolFromAseg($idReceptor, $asegurado);
            $resAuth = $this->solicitaAutorizacionService->send($reqSol, true);

            return $this->acreditacionService->registerResponse(
                $acreditacion,
                $resAuth,
                $reqSol
            );
        } catch (\Throwable $th) {
            $acreditacion->STATUS = Acreditacion::STATUS_ERROR;
            $acreditacion->STATUS_MESSAGE = $th->getMessage();
            $acreditacion->save();
            return $acreditacion;
        }
    }

    public function buildReqCodFromAseg(string $idReceptor, array $detalleAsegurado)
    {
        return [
            "idReceptor" => $idReceptor,
            "apPaternoPaciente" => $detalleAsegurado['apPaternoPaciente'],
            "noPaciente" => $detalleAsegurado['noPaciente'],
            "coAfPaciente" => $detalleAsegurado['coAfPaciente'],
            "apMaternoPaciente" => $detalleAsegurado['apMaternoPaciente'],
            "tiDocumento" => $detalleAsegurado['tiDoPaciente'],
            "nuDocumento" => $detalleAsegurado['nuDoPaciente'],
            "coProducto" => $detalleAsegurado['coProducto'],
            "deProducto" => $detalleAsegurado['coDescripcion'],
            "coInProducto" => "",
            "nuCobertura" => "",
            "deCobertura" => "",
            "caServicio" => "",
            "coCalservicio" => "",
            "beMaxInicial" => "",
            "coTiCobertura" => "",
            "coSuTiCobertura" => "",
            "coAplicativoTx" => "",
            "coEspecialidad" => "",
            "coParentesco" => $detalleAsegurado['coParentesco'],
            "nuPlan" => $detalleAsegurado['nuPlan'],
            "nuAutOrigen" => "",
            "tiAccidente" => "",
            "feAccidente" => "",
            "tiCaContratante" => $detalleAsegurado['tiCaContratante'] ?? '',
            "noPaContratante" => $detalleAsegurado['noPaContratante'],
            "noContratante" => $detalleAsegurado['noContratante'],
            "noMaContratante" => $detalleAsegurado['noMaContratante'],
            "tiDoContratante" => $detalleAsegurado['tiDoContratante'],
            "idReContratante" => $detalleAsegurado['idReContratante'],
            "coReContratante" => $detalleAsegurado['coReContratante'],
        ];
    }

    public function buildReqSolFromAseg(string $idReceptor, array $asegurado): array
    {
        // 1. consultar codigo de asegurado
        $reqCodigo = $this->buildReqCodFromAseg($idReceptor, $asegurado);
        $codigo = $this->consultaAseguradoCodigoService->send($reqCodigo, false);

        // 2. consltar regafi del asegurado
        $regafi = $this->consultaPacienteRegafiService->findByDocumentoAndIafas(
            $codigo['tiDoPaciente'],
            $codigo['nuDoPaciente'],
            $codigo['idRemitente'],
            false
        );

        // 3. construir request de solicitud de autorizacion
        $detalle = $codigo['detalles'][0] ?? [];

        $solicitud = [
            // Afiliacion
            'idReceptor' => $codigo['idRemitente'],
            'apPaternoPaciente' => $codigo['apPaternoPaciente'],
            'noPaciente' => $codigo['noPaciente'],
            'coAfPaciente' => $codigo['coAfPaciente'],
            'apMaternoPaciente' => $codigo['apMaternoPaciente'],
            'coEsPaciente' => $codigo['coEsPaciente'],
            'tiDoPaciente' => $codigo['tiDoPaciente'],
            'nuDoPaciente' => $codigo['nuDoPaciente'],
            'nuIdenEmpleador' => $codigo['coReContratante'], // TODO: revisar si es correcto
            'nuContratoPaciente' => $codigo['nuContratoPaciente'],
            'nuPoliza' => $codigo['nuPoliza'],
            'nuCertificado' => $codigo['nuCertificado'],
            'coTiPolizaAfiliacion' => $codigo['coTiPoliza'],
            'coProducto' => $codigo['coProducto'],
            'deProducto' => $codigo['deProducto'],
            'nuPlan' => $codigo['nuPlan'],
            'tiPlanSalud' => $codigo['tiPlanSalud'],
            'coMoneda' => $codigo['coMoneda'],
            'coParentesco' => $codigo['coParentesco'],
            'soBeneficio' => $codigo['soBeneficio'],
            'nuSoBeneficio' => $codigo['nuSoBeneficio'],
            'coEspecialidad' => $codigo['coEspecialidad'] ?? '',
            'feNacimiento' => $codigo['feNacimiento'],
            'genero' => $codigo['genero'],
            'esMarital' => $codigo['esMarital'],
            'feIniVigencia' => $codigo['feIniVigencia'],
            'feFinVigencia' => $codigo['feFinVigencia'],

            // Accidente
            'esCobertura' => $codigo['coEsPaciente'],
            'nuDecAccidente' => '',
            'idInfAccidente' => '',
            'deTiAccidente' => '',
            'feAfiliacion' => '',
            'feOcuAccidente' => '',

            // derivación de farmacia
            'nuAtencion' => '',
            'idDerFarmacia' => '',
            'tiProducto' => '',
            'deProductoDeFarmacia' => '',
            'feAtencion' => '',

            // Cobertura
            'nuCobertura' => $detalle['nuCobertura'],
            'obsCobertura' => '',
            'msgObs' => '',
            'msgConEspeciales' => '',

            // Contratante
            'caContratante' => $codigo['tiCaContratante'],
            'noPaContratante' => $codigo['noPaContratante'],
            'noContratante' => $codigo['noContratante'],
            'noMaContratante' => $codigo['noMaContratante'],
            'tiDoContratante' => $codigo['tiDoContratante'],
            'idReContratante' => $codigo['idReContratante'],
            'coReContratante' => $codigo['coReContratante'],

            // Titular
            'caTitular' => $codigo['caTitular'],
            'noPaTitular' => $codigo['noPaTitular'],
            'noTitular' => $codigo['noTitular'],
            'coAfTitular' => $codigo['coAfTitular'],
            'noMaTitular' => $codigo['noMaTitular'],
            'tiDoTitular' => $codigo['tiDoTitular'],
            'idReTitular' => $codigo['idReTitular'] ?? '', // no found
            'nuDoTitular' => $codigo['nuDoTitular'],
            'feIncTitular' => $codigo['feInsTitular'],

            // Coberturas/PreExistencias
            'nuCobPreExistencia' => $detalle['nuCobertura'],
            'beMaxInicial' => $detalle['beMaxInicial'],
            'canServicio' => $detalle['canServicio'],
            'idDeProducto' => $detalle['idProducto'],
            'coTiCobertura' => $detalle['coTiCobertura'],
            'coSubTiCobertura' => $detalle['coSubTiCobertura'],
            'msgObsPre' => $detalle['msgObs'],
            'msgConEspecialesPre' => $detalle['msgConEspeciales'],
            'coTiMoneda' => $detalle['coTiMoneda'],
            'coPagoFijo' => $detalle['coPagoFijo'],
            'coCalServicio' => $detalle['coCalServicio'],
            'canCalServicio' => $detalle['canCalServicio'],
            'coPagoVariable' => $detalle['coPagoVariable'],
            'flagCG' => $detalle['flagCaGarantia'],
            'deflagCG' => $detalle['deflagCaGarantia'],
            'feFinCarencia' => $detalle['feFinCarencia'],
            'feFinEspera' => $detalle['feFinEspera'],
            'coInRestriccion' => $detalle['coInRestriccion'], // extra

            // Regafi
            'caRegafi' => $regafi['caPaciente'] ?? '',
            'noPaRegafi' => $regafi['apPaternoPaciente'] ?? '',
            'noRegafi' => $regafi['noPaciente'] ?? '',
            'coAfRegafi' => $regafi['coPaciente'] ?? '',
            'noMaRegafi' => $regafi['apMaternoPaciente'] ?? '',
            'tiDoRegafi' => $regafi['tiDocumentoPaciente'] ?? '',
            'idReRegafi' => $regafi['idReContratante'] ?? 'XX5',
            'nuDoRegafi' => $regafi['nuDocumentoPaciente'] ?? '',
            'feNaRegafi' => $regafi['feNacePaciente'] ?? '',
            'geRegafi' => $regafi['gePaciente'] ?? '',
            'coPaisRegafi' => $regafi['coPaisPaciente'] ?? '',
            '_esRegafi' => $regafi['esPaciente'] ?? '', // extra
        ];

        // 4. hidratar catalogos para la solicitud
        $this->hydrateSolicitud($solicitud);

        return $solicitud;
    }

    public function hydrateSolicitud(array &$data): void
    {   
        // Paciente
        $data['_noPaciente'] = $this->buildApellidosNombres(
            $data['apPaternoPaciente'],
            $data['apMaternoPaciente'],
            $data['noPaciente']
        );

        $data['_tiDoPaciente'] = '';
        if(trim($data['tiDoPaciente']) !== '') {
            $catalogo = $this->catalogoService->getTipoDocumentoByCodigo($data['tiDoPaciente']);
            $data['_tiDoPaciente']  = $catalogo->DE_NOMCORTO ?? 'Unknown';
        }

        // $data['esMarital'] = 2;
        $data['_esMarital'] = '';
        if(trim($data['esMarital']) !== '') {
            $catalogo = $this->catalogoService->getEstadoCivilByCodigo($data['esMarital']);
            $data['_esMarital']  = $catalogo->NO_ESCIVIL ?? 'Unknown';
        }

        $data['_genero'] = '';
        if(trim($data['genero']) !== '') {
            $catalogo = $this->catalogoService->getGeneroByCodigo($data['genero']);
            $data['_genero']  = $catalogo->NO_GENAME ?? 'Unknown';
        }

        $data['_coParentesco'] = '';
        if(trim($data['coParentesco']) !== '') {
            $catalogo = $this->catalogoService->getFiliacionByCodigo($data['coParentesco']);
            $data['_coParentesco']  = $catalogo->NO_NAMEFILIACION ?? 'Unknown';
        }
        
        $data['_tiPlanSalud'] = '';
        if(trim($data['tiPlanSalud']) !== '') {
            $catalogo = $this->catalogoService->getTipoPlanByCodigo($data['tiPlanSalud']);
            $data['_tiPlanSalud']  = $catalogo->NO_TIPOPLAN ?? 'Unknown';
        }

        $data['_edad'] = '';
        if(trim($data['feNacimiento']) !== '') {
            $feNacimiento = Carbon::createFromFormat('Ymd', $data['feNacimiento']);
            $data['_edad']  = $feNacimiento->diffInYears(Carbon::now());
        }

        $data['_feNacimiento'] = '';
        if(trim($data['feNacimiento']) !== '') {
            $feNacimiento = Carbon::createFromFormat('Ymd', $data['feNacimiento']);
            $data['_feNacimiento']  = $feNacimiento->format('d/m/Y');
        }

        $data['_feIniVigencia'] = '';
        if(trim($data['feIniVigencia']) !== '') {
            $feIniVigencia = Carbon::createFromFormat('Ymd', $data['feIniVigencia']);
            $data['_feIniVigencia']  = $feIniVigencia->format('d/m/Y');
        }

        $data['_feFinVigencia'] = '';
        if(trim($data['feFinVigencia']) !== '') {
            $feFinVigencia = Carbon::createFromFormat('Ymd', $data['feFinVigencia']);
            $data['_feFinVigencia']  = $feFinVigencia->format('d/m/Y');
        }

        $data['_coEsPaciente'] = '';
        if(trim($data['coEsPaciente']) !== '') {
            $coEsPaciente = $this->catalogoService->getEstadoByCodigo($data['coEsPaciente']);
            $data['_coEsPaciente']  = $coEsPaciente->NO_ESTADONAME ?? 'Unknown';
        }

        // Titular
        $data['_noPaTitular'] = $this->buildApellidosNombres(
            $data['noPaTitular'],
            $data['noMaTitular'],
            $data['noPaTitular']
        );

        $data['_tiDoTitular'] = '';
        if(trim($data['tiDoTitular']) !== '') {
            $catalogo = $this->catalogoService->getTipoDocumentoByCodigo($data['tiDoTitular']);
            $data['_tiDoTitular']  = $catalogo->DE_NOMCORTO ?? 'Unknown';
        }

        $data['_coMoneda'] = '';
        if(trim($data['coMoneda']) !== '') {
            $catalogo = $this->catalogoService->getTipoMonedaByCodigo($data['coMoneda']);
            $data['_coMoneda']  = $catalogo->NO_MONENAME ?? 'Unknown';
        }

        // Contratante
        $data['_noContratante'] = $this->buildApellidosNombres(
            $data['noPaContratante'],
            $data['noMaContratante'],
            $data['noContratante']
        );

        $data['_tiDoContratante'] = '';
        if(trim($data['tiDoContratante']) !== '') {
            $catalogo = $this->catalogoService->getTipoDocumentoByCodigo($data['tiDoContratante']);
            $data['_tiDoContratante']  = $catalogo->DE_NOMCORTO ?? 'Unknown';
        }

        $data['_coTiPolizaAfiliacion'] = '';
        if(trim($data['coTiPolizaAfiliacion']) !== '') {
            $catalogo = $this->catalogoService->getTipoAfiliacionByCodigo($data['coTiPolizaAfiliacion']);
            $data['_coTiPolizaAfiliacion']  = $catalogo->NO_AFINAME ?? 'Unknown';
        }

        $data['_feIncTitular'] = '';
        if(trim($data['feIncTitular']) !== '') {
            $feIncTitular = Carbon::createFromFormat('Ymd', $data['feIncTitular']);
            $data['_feIncTitular']  = $feIncTitular->format('d/m/Y');
        }

        // Regafi
        $_feNaRegafi = '';
        $data['_feNaRegafi'] = '';
        if(trim($data['feNaRegafi']) !== '') {
            $_feNaRegafi = Carbon::createFromFormat('Ymd', $data['feNaRegafi']);
            $data['_feNaRegafi']  = $_feNaRegafi->format('d/m/Y');
        }

        $data['_geRegafi'] = '';
        if(trim($data['geRegafi']) !== '') {
            $catalogo = $this->catalogoService->getGeneroByCodigo($data['geRegafi']);
            $data['_geRegafi']  = $catalogo->NO_GENAME ?? 'Unknown';
        }

        $data['_noRegafi'] = $this->buildApellidosNombres(
            $data['noPaRegafi'],
            $data['noMaRegafi'],
            $data['noRegafi']
        );

        // Beneficios
        $data['_coCobertura'] = $data['coTiCobertura'] . $data['coSubTiCobertura'];

        $data['_coTiMoneda'] = '';
        if(trim($data['coTiMoneda']) !== '') {
            $catalogo = $this->catalogoService->getTipoMonedaByCodigo($data['coTiMoneda']);
            $data['_coTiMoneda']  = $catalogo->NO_MONENAME ?? 'Unknown';
        }

        $data['_coInRestriccion'] = '';
        if(trim($data['coInRestriccion']) !== '') {
            $catalogo = $this->catalogoService->getIndiRestricByCodigo($data['coInRestriccion']);
            $data['_coInRestriccion']  = $catalogo->NO_INRESTRIC ?? 'Unknown';
        }

        $data['_coPagoFijo'] = '';
        if(trim($data['coPagoFijo']) !== '') {
            $data['_coPagoFijo'] = $data['coPagoFijo'].' '.$data['_coTiMoneda'].' POR SERVICIO';
        }
        
        $data['_coPagoVariable'] = '';
        if(trim($data['coPagoVariable']) !== '') {
            $data['_coPagoVariable'] = 'CUBIERTO AL '.$data['coPagoVariable'].'%';
        }

        $data['_msgObsEsp'] = [];
        if(trim($data['msgObs']) !== '') {
            $data['_msgObsEsp'][] = $data['msgObs'];
        }
        if(trim($data['msgConEspeciales']) !== '') {
            $data['_msgObsEsp'][] = $data['msgConEspeciales'];
        }
        $data['_msgObsEsp'] = implode(" \n ", $data['_msgObsEsp']);

        $data['_feFinCarencia'] = '';
        if(trim($data['feFinCarencia']) !== '') {
            $_feFinCarencia = Carbon::createFromFormat('Ymd', $data['feFinCarencia']);
            $data['_feFinCarencia']  = $_feFinCarencia->format('d/m/Y');
        }

        $data['_feFinEspera'] = '';
        if(trim($data['feFinEspera']) !== '') {
            $_feFinEspera = Carbon::createFromFormat('Ymd', $data['feFinEspera']);
            $data['_feFinEspera']  = $_feFinEspera->format('d/m/Y');
        }
    }

    public function buildApellidosNombres(string $paterno, string $materno, string $nombres): string
    {
        $paterno = trim($paterno);
        $materno = trim($materno);
        $nombres = trim($nombres);

        $value = implode(' ', [
            $paterno,
            $materno,
            $nombres,
        ]);

        return trim($value);
    }
}
