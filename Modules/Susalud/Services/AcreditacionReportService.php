<?php

namespace Modules\Susalud\Services;

use App\Services\ToolkitService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;
use Modules\Susalud\Models\Acreditacion;

class AcreditacionReportService
{
    protected CatalogoService $catalogoService;
    protected ToolkitService $toolkitService;

    public function __construct(CatalogoService $catalogoService, ToolkitService $toolkitService)
    {
        $this->catalogoService = $catalogoService;
        $this->toolkitService = $toolkitService;
    }

    public function getImgB64($relPath): ?string
    {
        $path = public_path($relPath);
        if (!file_exists($path)) {
            return null;
        }
        return base64_encode(file_get_contents($path));
    }

    public function reporte(Acreditacion $acreditacion)
    {
        $reqSol = $acreditacion->REQ_SOL ?? [];
        $reqBean = $acreditacion->Transaccion->REQ_BEAN ?? [];
        $ipress = $this->catalogoService->getIpressByCodigo($reqBean['idRemitente']);
        $aseguradora = $acreditacion->Aseguradora;

        $noRegistrador = $acreditacion->Registrador->ApellidosNombres ?? 'SISTEMA PAKAMUROS';
        $feAutorizacion = $acreditacion->feAutorizacion? $acreditacion->feAutorizacion->format('d/m/Y H:i') : '';

        $imgSusalud = $this->getImgB64("build/img/susalud/susalud.png");
        $imgPersona = $this->getImgB64("build/img/susalud/sombra.png");
        $imgIafas = $this->getImgB64("build/img/susalud/iafas/{$aseguradora->CO_IAFASCODE}.png");

        $params = [
            // HEADER
            "noIafas" => $aseguradora->NO_IAFASNAME,
            "coIpress" => $ipress->CO_RENIPRESS,
            "noIpress" => $ipress->DE_IPRESSCOMERC,
            "nuAutorizacion" => $acreditacion->NRO_AUTORIZACION,
            "imgSusalud" => $imgSusalud,
            "imgPersona" => $imgPersona,
            "imgIafas" => $imgIafas,

            // DATOS DE PACIENTE
            "nuAsegurado" => $reqSol['coAfPaciente'] ?? '',
            "noProducto" => $reqSol['deProducto'] ?? '',
            "noPaciente" => $reqSol['_noPaciente'] ?? '',
            "noGePaciente" => $reqSol['_genero'] ?? '',
            "edadPaciente" => $reqSol['_edad'] ?? '',
            "tiDoPaciente" => $reqSol['_tiDoPaciente'] ?? '',
            "inicioVigencia" => $reqSol['_feIniVigencia'] ?? '',
            "nuSolOrigen" => "",
            "feNaPaciente" => $reqSol['_feNacimiento'] ?? '',
            "nuDecAccidente" => $bean['nuDecAccidente'] ?? '',
            "noParentesco" => $reqSol['_coParentesco'] ?? '',
            "nuDoPaciente" => $reqSol['nuDoPaciente'] ?? '',
            "finVigencia" => $reqSol['_feFinVigencia'] ?? '',
            "noEsPaciente" => $reqSol['_coEsPaciente'] ?? '',
            "noEsMarital" => $reqSol['_esMarital'] ?? '',
            "nuPoliza" => $reqSol['nuPoliza'] ?? '',
            "noMoneda" => $reqSol['_coMoneda'] ?? '',

            // DATOS DEL TITULAR
            "noTitular" => $reqSol['_noPaTitular'] ?? '',
            "noTiDoTitular" => $reqSol['_tiDoTitular'] ?? '',
            "nuDoTitular" => $reqSol['nuDoTitular'] ?? '',
            "noTiAfiliacion" => $reqSol['_coTiPolizaAfiliacion'] ?? '',
            "nuPlan" => $reqSol['nuPlan'] ?? '',
            "noPlanSalud" => $reqSol['_tiPlanSalud'] ?? '',
            "noContratante" => $reqSol['_noContratante'] ?? '',

            "noEspecialidad" => $bean['coEspecialidad'] ?? '',
            "feAutorizacion" => $feAutorizacion,
            "feImpresion" => now()->format('d/m/Y H:i'),
            "noRegistrador" => $noRegistrador,

            // COBERTURA
            "noTiCobertura" => $reqSol['_coCobertura'] ?? '',
            "noSubTiCobertura" => $reqSol['deflagCG'] ?? '',
            "noInRestriccion" => $reqSol['_coInRestriccion'] ?? '',
            "noCoPagoFijo" => $reqSol['_coPagoFijo'] ?? '',
            "noCoPagoVariable" => $reqSol['_coPagoVariable'] ?? '',
            "feFinCarencia" => $reqSol['_feFinCarencia'] ?? '',
            "msgConEspeciales" => $reqSol['_msgObsEsp'] ?? '',

            "obsAsegurado" => $reqBean['msgObs'] ?? '',
            "obsAdicionales" => '',

            // Datos Registro Afiliados
            "nuDoRegafi" => $reqSol['nuDoRegafi'] ?? '',
            "noGeRegafi" => $reqSol['_geRegafi'] ?? '',
            "feNaRegafi" => $reqSol['_feNaRegafi'] ?? '',
            "noEsRegafi" => $reqSol['_esRegafi'] ?? '',
            "noRegafi" => $reqSol['_noRegafi'] ?? '',
            "noIpressAdscrita" => "",

            // Footer
            "noImpresor" => auth()->user()->FullName ?? 'SISTEMA PAKAMUROS',
            "noSoftware" => "PAKAMUROS SOFT",
            "noOrigen" => "ACREDITA SALUD",
            "noDepartamento" => $ipress->DEPARTAMENTO,
            "noProvincia" => $ipress->PROVINCIA,
            "noDistrito" => $ipress->DISTRITO,
            "noDireccion" => $ipress->DIRECCION
        ];

        $baseUrl = $this->toolkitService->getBaseUrl();
        $urlReport = "{$baseUrl}/api/susalud/report";
        // dd($urlReport, $params);

        $response = Http::asJson()
            ->withHeaders(['Accept' => 'application/pdf'])
            ->post($urlReport, $params);

        // dd($urlReport, $response->status(), $response->body());

        if ($response->successful()) {
            return Response::make(
                $response->body(),
                200,
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="reporte.pdf"',
                ]
            );
        }


        return response()->json(['error' => 'No se pudo generar el PDF'], 500);
    }

    public function reporte2(Acreditacion $acreditacion)
    {
        $tx = $acreditacion->transaccion;
        $bean = $tx->REQ_BEAN ?? [];
        $beanRes = $tx->RES_BEAN ?? [];


        $iafa = $this->catalogoService->getIafasByCodigo($bean['idReceptor']);
        $ipress = $this->catalogoService->getIpressByCodigo($bean['idRemitente']);

        $noPaciente = implode(' ', [
            $bean['apPaternoPaciente'] ?? '',
            $bean['apMaternoPaciente'] ?? '',
            $bean['noPaciente'] ?? '',
        ]);

        $_genero = $bean['genero'] ?? '';
        if(trim($_genero) !== '') {
            $item = $this->catalogoService->getGeneroByCodigo($_genero);
            $_genero = $item->NO_GENAME ?? '';
        }

        $_tiDoPaciente = $bean['tiDoPaciente'] ?? '';
        if(trim($_tiDoPaciente) !== '') {
            $item = $this->catalogoService->getTipoDocumentoByCodigo($_tiDoPaciente);
            $_tiDoPaciente = $item->DE_NOMCORTO ?? '';
        }

        $_edad = '';
        $_feNaPaciente = $bean['feNacimiento'] ?? '';
        if(trim($_feNaPaciente) !== '') {
            $_feNaPaciente = Carbon::createFromFormat('Ymd', $_feNaPaciente);
            $_edad = $_feNaPaciente->diffInYears($acreditacion->CREATED_AT);
            $_feNaPaciente = $_feNaPaciente->format('d/m/Y');
        }

        $_feIniVigencia = $bean['feIniVigencia'] ?? '';
        if(trim($_feIniVigencia) !== '') {
            $_feIniVigencia = Carbon::createFromFormat('Ymd', $_feIniVigencia)->format('d/m/Y');
        }
        
        $_feFinVigencia = $bean['feFinVigencia'] ?? '';
        if(trim($_feFinVigencia) !== '') {
            $_feFinVigencia = Carbon::createFromFormat('Ymd', $_feFinVigencia)->format('d/m/Y');
        }

        $_coParentesco = $bean['coParentesco'] ?? '';
        if(trim($_coParentesco) !== '') {
            $item = $this->catalogoService->getFiliacionByCodigo($_coParentesco);
            $_coParentesco = $item->NO_NAMEFILIACION ?? '';
        }

        $_coEsPaciente = $bean['coEsPaciente'] ?? '';
        if(trim($_coEsPaciente) !== '') {
            $item = $this->catalogoService->getEstadoByCodigo($_coEsPaciente);
            $_coEsPaciente = $item->NO_ESTADONAME ?? '';
        }

        $_esMarital = $bean['esMarital'] ?? '';
        if(trim($_esMarital) !== '') {
            $item = $this->catalogoService->getEstadoCivilByCodigo($_esMarital);
            $_esMarital = $item->NO_ESCIVIL ?? '';
        }

        $_coMoneda = $bean['coMoneda'] ?? '';
        if(trim($_coMoneda) !== '') {
            $item = $this->catalogoService->getTipoMonedaByCodigo($_coMoneda);
            $_coMoneda = $item->NO_MONENAME ?? 'SOLES';
        }

        $_noTitular = implode(' ', [
            $bean['noPaTitular'] ?? '',
            $bean['noMaTitular'] ?? '',
            $bean['noTitular'] ?? '',
        ]);

        $_tiPlanSalud = $bean['tiPlanSalud'] ?? '';
        if(trim($_tiPlanSalud) !== '') {
            $item = $this->catalogoService->getTipoPlanByCodigo($_tiPlanSalud);
            $_tiPlanSalud = $item->NO_TIPOPLAN ?? '';
        }

        $_tiDoTitular = $bean['tiDoTitular'] ?? '';
        if(trim($_tiDoTitular) !== '') {
            $item = $this->catalogoService->getTipoDocumentoByCodigo($_tiDoTitular);
            $_tiDoTitular = $item->DE_NOMCORTO ?? '';
        }

        $_tiDoTitular = $bean['tiDoTitular'] ?? '';
        if(trim($_tiDoTitular) !== '') {
            $item = $this->catalogoService->getTipoDocumentoByCodigo($_tiDoTitular);
            $_tiDoTitular = $item->DE_NOMCORTO ?? '';
        }

        $_coTiPolizaAfiliacion = $bean['coTiPolizaAfiliacion'] ?? '';
        if(trim($_coTiPolizaAfiliacion) !== '') {
            $item = $this->catalogoService->getTipoAfiliacionByCodigo($_coTiPolizaAfiliacion);
            $_coTiPolizaAfiliacion  = $item->NO_AFINAME ?? 'Unknown';
        }

        $_noContratante = implode(' ', [
            $bean['noPaContratante'] ?? '',
            $bean['noMaContratante'] ?? '',
            $bean['noContratante'] ?? '',
        ]);

        $_feFinCarencia = $bean['feFinCarencia'] ?? '';
        if(trim($_feFinCarencia) !== '') {
            $_feFinCarencia = Carbon::createFromFormat('Ymd', $_feFinCarencia)->format('d/m/Y');
        }


        $msgObsCon = [];
        if( trim($bean['msgObsPre']) !== '' ) $msgObsCon[] = $bean['msgObsPre'];
        if( trim($bean['msgConEspeciales']) !== '' ) $msgObsCon[] = $bean['msgConEspeciales'];
        $_msgObsCon = implode(' - ', $msgObsCon);

        $_coCobertura = ($bean['coTiCobertura'] ?? '') . "" .($bean['coSubTiCobertura'] ?? '');

        
        $_coTiMoneda = $bean['coTiMoneda'] ?? '';
        if(trim($_coTiMoneda) !== '') {
            $item = $this->catalogoService->getTipoMonedaByCodigo($_coTiMoneda);
            $_coTiMoneda = $item->NO_MONENAME ?? '';
        }

        $_coPagoFijo = $bean['coPagoFijo'] ?? '';
        if(trim($_coPagoFijo) !== '') {
            $_coPagoFijo = "{$_coPagoFijo} {$_coTiMoneda} POR SERVICIO";
        }

        $_coPagoVariable = $bean['coPagoVariable'] ?? '';
        if(trim($_coPagoVariable) !== '') {
            $_coPagoVariable = "CUBIERTO AL {$_coPagoVariable}%";
        }

        $_coTiMoneda = $bean['coTiMoneda'] ?? '';
        if(trim($_coTiMoneda) !== '') {
            $item = $this->catalogoService->getTipoMonedaByCodigo($_coTiMoneda);
            $_coTiMoneda = $item->NO_MONENAME ?? '';
        }

        $_noRegafi = implode(' ', [
            $bean['noPaRegafi'] ?? '',
            $bean['noMaRegafi'] ?? '',
            $bean['noRegafi'] ?? '',
        ]);

        $_feNaRegafi = $bean['feNaRegafi'] ?? '';
        if(trim($_feNaRegafi) !== '') {
            $_feNaRegafi = Carbon::createFromFormat('Ymd', $_feNaRegafi)->format('d/m/Y');
        }

        $_geRegafi = $bean['geRegafi'] ?? '';
        if(trim($_geRegafi) !== '') {
            $item = $this->catalogoService->getGeneroByCodigo($_geRegafi);
            $_geRegafi = $item->NO_GENAME ?? '';
        }

        $feHoAutoriazacion = Carbon::createFromFormat('YmdHis', $beanRes['feTransaccion'] . $beanRes['hoTransaccion']);
        $_feHoAutoriazacion = $feHoAutoriazacion->format('d/m/Y H:i');

        $registradorPor = $acreditacion->registrador->IdEmpleado ? $acreditacion->registrador->FullName : 'SISTEMA PAKAMUROS';

        $_coInRestriccion = $acreditacion->REQ_META['codigo']['detalles'][0]['_coInRestriccion'] ?? '';

        $_noEsRegafi = $acreditacion->REQ_META['regafi']['esPaciente'] ?? '';

        $params = [
            // HEADER
            "noIafas" => $iafa->NO_IAFASNAME,
            "coIpress" => $ipress->CO_RENIPRESS,
            "noIpress" => $ipress->DE_IPRESSCOMERC,
            "nuAutorizacion" => $acreditacion->NRO_AUTORIZACION,
            "imgSusalud" => "http://192.168.27.20/build/img/susalud/susalud.png",
            "imgPersona" => "http://192.168.27.20/build/img/susalud/sombra.png",
            "imgIafas" => "http://192.168.27.20/build/img/susalud/iafas/{$iafa->CO_IAFASCODE}.png",

            // DATOS DE PACIENTE
            "nuAsegurado" => $bean['coAfPaciente'] ?? '',
            "noProducto" => $bean['deProducto'] ?? '',
            "noPaciente" => $noPaciente,
            "noGePaciente" => $_genero,
            "edadPaciente" => $_edad,
            "tiDoPaciente" => $_tiDoPaciente,
            "inicioVigencia" => $_feIniVigencia,
            "nuSolOrigen" => "",
            "feNaPaciente" => $_feNaPaciente,
            "nuDecAccidente" => $bean['nuDecAccidente'] ?? '',
            "noParentesco" => $_coParentesco,
            "nuDoPaciente" => $bean['nuDoPaciente'] ?? '',
            "finVigencia" => $_feFinVigencia,
            "noEsPaciente" => $_coEsPaciente,
            "noEsMarital" => $_esMarital,
            "nuPoliza" => $bean['nuPoliza'] ?? '',
            "noMoneda" => $_coMoneda,

            // DATOS DEL TITULAR
            "noTitular" => $_noTitular,
            "noTiDoTitular" => $_tiDoTitular,
            "nuDoTitular" => $bean['nuDoTitular'] ?? '',
            "noTiAfiliacion" => $_coTiPolizaAfiliacion,
            "nuPlan" => $bean['nuPlan'] ?? '',
            "noPlanSalud" => $_tiPlanSalud,
            "noContratante" => $_noContratante,

            "noEspecialidad" => $bean['coEspecialidad'] ?? '',
            "feAutorizacion" => $_feHoAutoriazacion,
            "feImpresion" => now()->format('d/m/Y H:i'),
            "noRegistrador" => $registradorPor,

            // COBERTURA
            "noTiCobertura" => $_coCobertura,
            "noSubTiCobertura" => $bean['deflagCG'] ?? '',
            "noInRestriccion" => $_coInRestriccion,
            "noCoPagoFijo" => $_coPagoFijo,
            "noCoPagoVariable" => $_coPagoVariable,
            "feFinCarencia" => $_feFinCarencia,
            "msgConEspeciales" => $_msgObsCon,

            "obsAsegurado" => $bean['msgObs'] ?? '',
            "obsAdicionales" => '',

            // Datos Registro Afiliados
            "nuDoRegafi" => $bean['nuDoRegafi'] ?? '',
            "noGeRegafi" => $_geRegafi,
            "feNaRegafi" => $_feNaRegafi,
            "noEsRegafi" => $_noEsRegafi,
            "noRegafi" => $_noRegafi,
            "noIpressAdscrita" => "",
            // "noIpressAdscrita" => "00004236 - COLASAY, CALLE CALLE SANTA ROSA S/N NÚMERO S/N DISTRITO COLASAY PROVINCIA JAEN DEPARTAMENTO CAJAMARCA",

            // Footer
            "noImpresor" => auth()->user()->FullName ?? 'Sistema Pakamuros',
            "noSoftware" => "PAKAMUROS SOFT",
            "noOrigen" => "ACREDITA SALUD",
            "noDepartamento" => $ipress->DEPARTAMENTO,
            "noProvincia" => $ipress->PROVINCIA,
            "noDistrito" => $ipress->DISTRITO,
            "noDireccion" => $ipress->DIRECCION
        ];

        $response = Http::asJson()
            ->withHeaders(['Accept' => 'application/pdf'])
            ->post('http://localhost:9090/api/report', $params);

        if ($response->successful()) {
            return Response::make(
                $response->body(),
                200,
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="reporte.pdf"',
                ]
            );
        }

        return response()->json(['error' => 'No se pudo generar el PDF'], 500);
    }
}