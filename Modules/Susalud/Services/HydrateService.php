<?php

namespace Modules\Susalud\Services;

use Carbon\Carbon;
use Modules\Susalud\Models\Transaccion;

class HydrateService
{
    protected CatalogoService $catalogoService;

    protected array $hydrators = [
        Transaccion::CODE_271_REGAFI => 'consultaRegafi',
        Transaccion::CODE_271_CON_NOM => 'consultaAsegurado',
        Transaccion::CODE_271_CON_COD => 'consultaAseguradoCodigo',
        Transaccion::CODE_977_RES_AUT => 'solicitaAutorizacion',
    ];

    public function __construct(CatalogoService $catalogoService)
    {
        $this->catalogoService = $catalogoService;
    }

    public function hydrate(string $txnCode, array $data): array
    {
        $method = $this->hydrators[$txnCode] ?? null;

        if (!$method || !method_exists($this, $method)) {
            throw new \InvalidArgumentException("No hydrator defined for transaction: $txnCode");
        }

        return $this->{$method}($data);
    }

    public function solicitaAutorizacion(array $data): array
    {
        if (trim($data['coError']) !== '' && trim($data['inCoErrorEncontrado']) !== '') {
            $codigo = $this->catalogoService->getErrorSolicitudByTipoAndCodigo($data['coError'], $data['inCoErrorEncontrado']);
            $data['_coError'] = $codigo->DE_ERRORACRE ?? 'Unknown';
        }

        return $data;
    }

    public function consultaRegafi(array $data): array
    {
        $data['detalles'] = array_map(function ($detalle) {

            $aseguradora = $this->catalogoService->getIafasByCodigo($detalle['coAseguradora']);
            $producto = $this->catalogoService->getProductoByCodigoAndIafasCodigo($detalle['coProductoPaciente'], $detalle['coAseguradora']);
            $parentesco = $this->catalogoService->getFiliacionByCodigo($detalle['coVinculoFamPaciente']);
            $genero = $this->catalogoService->getGeneroByCodigo($detalle['gePaciente']);

            $detalle['_codigoAsegurado'] = $detalle['coPaciente'] ?? 'Unknown';
            $detalle['_contratante'] = $detalle['nuDocumentoContratante'] ?? 'Unknown';
            $detalle['_producto'] = $producto->NO_PRODNAME ?? 'Unknown';
            $detalle['_nacimiento'] = $detalle['feNacePaciente']? Carbon::createFromFormat('Ymd', $detalle['feNacePaciente'])->format('d/m/Y'): null;
            $detalle['_parentesco'] = $parentesco->NO_NAMEFILIACION ?? 'Unknown';
            $detalle['_estado'] = $detalle['esPaciente'] ?? 'Unknown';
            $detalle['_genero'] = $genero->NO_GENAME ?? 'Unknown';
            $detalle['_aseguradora'] = $aseguradora->NO_SHORTNAME ?? 'Unknown';

            $detalle['_noPaciente'] = $this->buildApellidosNombres(
                $detalle['apPaternoPaciente'] ?? '',
                $detalle['apMaternoPaciente'] ?? '',
                $detalle['noPaciente'] ?? ''
            );

            return $detalle;

        }, $data['detalles'] ?? []);

        return $data;
    }

    public function consultaAsegurado(array $data): array
    {
        $idRemitente = trim($data['idRemitente'] ?? '');
        $aseguradora = null;
        if($idRemitente !== '') {
            $aseguradora = $this->catalogoService->getIafasByCodigo($idRemitente);
        }

        $data['detalles'] = array_map(function ($detalle) use ($idRemitente, $aseguradora) {
            $detalle['coAseguradora'] = $idRemitente;
            $parentesco = $this->catalogoService->getFiliacionByCodigo($detalle['coParentesco']);
            $estado = $this->catalogoService->getEstadoByCodigo($detalle['coEsPaciente']);
            $genero = $this->catalogoService->getGeneroByCodigo($detalle['genero']);

            $detalle['_codigoAsegurado'] = $detalle['coAfPaciente'] ?? 'Unknown';
            $detalle['_contratante'] = $detalle['coReContratante'] ?? 'Unknown';
            $detalle['_producto'] = $detalle['coDescripcion'] ?? 'Unknown';
            $detalle['_nacimiento'] = $detalle['feNacimiento']? Carbon::createFromFormat('Ymd', $detalle['feNacimiento'])->format('d/m/Y'): null;
            $detalle['_parentesco'] = $parentesco->NO_NAMEFILIACION ?? 'Unknown';
            $detalle['_estado'] = $estado->NO_ESTADONAME ?? 'Unknown';
            $detalle['_genero'] = $genero->NO_GENAME ?? 'Unknown';
            $detalle['_aseguradora'] = $aseguradora->NO_SHORTNAME ?? 'Unknown';

            return $detalle;

        }, $data['detalles'] ?? []);
        return $data;
    }

    public function consultaAseguradoCodigo(array $data): array
    {
        $data['_genero'] = '';
        if(trim($data['genero']) !== '') {
            $genero = $this->catalogoService->getGeneroByCodigo($data['genero']);
            $data['_genero']  = $genero->NO_GENAME ?? 'Unknown';
        }

        $data['_tiDoPaciente'] = '';
        if(trim($data['tiDoPaciente']) !== '') {
            $tiDoPaciente = $this->catalogoService->getTipoDocumentoByCodigo($data['tiDoPaciente']);
            $data['_tiDoPaciente']  = $tiDoPaciente->DE_NOMCORTO ?? 'Unknown';
        }

        $data['_coParentesco'] = '';
        if(trim($data['coParentesco']) !== '') {
            $coParentesco = $this->catalogoService->getFiliacionByCodigo($data['coParentesco']);
            $data['_coParentesco']  = $coParentesco->NO_NAMEFILIACION ?? 'Unknown';
        }

        $data['_coEsPaciente'] = '';
        if(trim($data['coEsPaciente']) !== '') {
            $coEsPaciente = $this->catalogoService->getEstadoByCodigo($data['coEsPaciente']);
            $data['_coEsPaciente']  = $coEsPaciente->NO_ESTADONAME ?? 'Unknown';
        }

        $data['_feNacimiento'] = '';
        if(trim($data['feNacimiento']) !== '') {
            $feNacimiento = Carbon::createFromFormat('Ymd', $data['feNacimiento']);
            $data['_feNacimiento']  = $feNacimiento->format('d/m/Y');
        }

        $data['_edad'] = '';
        if(trim($data['feNacimiento']) !== '') {
            $feNacimiento = Carbon::createFromFormat('Ymd', $data['feNacimiento']);
            $data['_edad']  = $feNacimiento->diffInYears(Carbon::now());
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

        $data['_tiPlanSalud'] = '';
        if(trim($data['tiPlanSalud']) !== '') {
            $tiPlanSalud = $this->catalogoService->getTipoPlanByCodigo($data['tiPlanSalud']);
            $data['_tiPlanSalud']  = $tiPlanSalud->NO_TIPOPLAN ?? 'Unknown';
        }

        $data['_tiDoTitular'] = '';
        if(trim($data['tiDoTitular']) !== '') {
            $tiDoTitular = $this->catalogoService->getTipoDocumentoByCodigo($data['tiDoTitular']);
            $data['_tiDoTitular']  = $tiDoTitular->DE_NOMCORTO ?? 'Unknown';
        }

        $data['_tiDoContratante'] = '';
        if(trim($data['tiDoContratante']) !== '') {
            $tiDoContratante = $this->catalogoService->getTipoDocumentoByCodigo($data['tiDoContratante']);
            $data['_tiDoContratante']  = $tiDoContratante->DE_NOMCORTO ?? 'Unknown';
        }

        $data['_coMoneda'] = '';
        if(trim($data['coMoneda']) !== '') {
            $coMoneda = $this->catalogoService->getTipoMonedaByCodigo($data['coMoneda']);
            $data['_coMoneda']  = $coMoneda->NO_MONENAME ?? 'Unknown';
        }

        $data['_feInsTitular'] = '';
        if(trim($data['feInsTitular']) !== '') {
            $feInsTitular = Carbon::createFromFormat('Ymd', $data['feInsTitular']);
            $data['_feInsTitular']  = $feInsTitular->format('d/m/Y');
        }

        $data['_coTiPoliza'] = '';
        if(trim($data['coTiPoliza']) !== '') {
            $coTiPoliza = $this->catalogoService->getTipoAfiliacionByCodigo($data['coTiPoliza']);
            $data['_coTiPoliza']  = $coTiPoliza->NO_AFINAME ?? 'Unknown';
        }


        $data['detalles'] = array_map(function ($detalle) {

            $detalle['_coTiMoneda'] = '';
            if(trim($detalle['coTiMoneda']) !== '') {
                $coTiMoneda = $this->catalogoService->getTipoMonedaByCodigo($detalle['coTiMoneda']);
                $detalle['_coTiMoneda']  = $coTiMoneda->NO_MONENAME ?? 'Unknown';
            }

            $detalle['_coInRestriccion'] = '';
            if(trim($detalle['coInRestriccion']) !== '') {
                $coInRestriccion = $this->catalogoService->getIndiRestricByCodigo($detalle['coInRestriccion']);
                $detalle['_coInRestriccion']  = $coInRestriccion->NO_INRESTRIC ?? 'Unknown';
            }

            $detalle['_coPagoFijo'] = '';
            if(trim($detalle['coPagoFijo']) !== '') {
                $detalle['_coPagoFijo'] = $detalle['coPagoFijo'].' '.$detalle['_coTiMoneda'].' POR SERVICIO';
            }
            
            $detalle['_coPagoVariable'] = '';
            if(trim($detalle['coPagoVariable']) !== '') {
                $detalle['_coPagoVariable'] = 'CUBIERTO AL '.$detalle['coPagoVariable'].'%';
            }


            $detalle['_obs'] = [];
            if(trim($detalle['msgObs']) !== '') {
                $detalle['_obs'][] = $detalle['msgObs'];
            }
            if(trim($detalle['msgConEspeciales']) !== '') {
                $detalle['_obs'][] = $detalle['msgConEspeciales'];
            }
            $detalle['_obs'] = implode(" \n ", $detalle['_obs']);

            $detalle['_coCobertura'] = $detalle['coTiCobertura']."".$detalle['coSubTiCobertura'];

            return $detalle;

        }, $data['detalles'] ?? []);

        return $data;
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
