<?php

namespace Modules\Susalud\Services;

use Carbon\Carbon;

class AttachService
{
    protected CatalogoService $catalogoService;

    public function __construct(CatalogoService $catalogoService)
    {
        $this->catalogoService = $catalogoService;
    }

    public function consultaSegurosDetalles(array $detalles): array
    {
        return array_map(function ($detalle) {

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

            return $detalle;

        }, $detalles);
    }

    public function consultaAseguradoDetalles(array $detalles): array
    {
        $aseguradora = $this->catalogoService->getIafasByCodigo(request()->idReceptor);

        return array_map(function ($detalle) use ($aseguradora) {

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

        }, $detalles);
    }

}
