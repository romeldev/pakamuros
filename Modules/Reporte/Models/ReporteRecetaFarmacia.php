<?php

namespace Modules\Reporte\Models;

use App\SIGH\Models\Common\RecetaFarm;
use Modules\Firma\Models\Doc;

class ReporteRecetaFarmacia extends ReporteBase
{   
    protected $resourceClass = RecetaFarm::class;

    protected string $viewHeaderName = 'reporte::receta-farmacia.header';

    protected string $viewFooterName = 'reporte::receta-farmacia.footer';

    protected string $viewName = 'reporte::receta-farmacia.body';

    protected string $docTypeReport = Doc::RECETA_FARMACIA;

    public function loadViewData()
    {
        $this->resource->load([
            'Atencion.AtencionDiagnosticos.Diagnostico',
            'Atencion.AtencionDiagnosticos.SubClasificacionDx',
            'Detalles.Diagnostico',
            'Detalles.Item',
        ]);

        $this->viewData = [
            'receta' => $this->resource,
        ];
    }
}

