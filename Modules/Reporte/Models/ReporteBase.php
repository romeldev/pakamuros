<?php

namespace Modules\Reporte\Models;

use App\Services\TicketGenerator;
use Modules\Firma\Models\Doc;

class ReporteBase
{   
    protected $resource;

    protected $resourceClass;

    protected string $viewHeaderName;

    protected string $viewFooterName;

    protected string $viewName;

    public string $paperSize = 'large'; // large or ticket

    protected $viewData = [];

    protected $loadedViewData = false;

    // with doc resource

    protected bool $hasDoc;

    protected string $docTypeReport;

    protected Doc $doc;

    protected $loadedDoc = false;

    public function __construct($resource)
    {
        if($resource) {
            if($resource instanceof $this->resourceClass) {
                $this->setResource($resource);
            }else if(is_numeric($resource) && is_string($this->resourceClass)) {
                $this->loadResource($resource);
            }
        }
    }

    public function loadResource($id)
    {
        $resource = $this->resourceClass::find($id);
        $this->setResource($resource);
    }

    public function setResource($resource)
    {
        $this->resource = $resource;
    }

    public function getResource()
    {
        return $this->resource;
    }

    public function loadViewData()
    {
        $this->viewData = [
            'recource' => $this->resource,
        ];
    }

    public function getViewData()
    {
        if(!$this->loadedViewData) {
            \Log::info('Cargando datos de la vista');
            $this->loadViewData();
            $this->loadedViewData = true;
        }
        return $this->viewData;
    }

    public function getHtmlHeader()
    {
        if(!empty($this->viewHeaderName)) {
            return view($this->viewHeaderName, $this->getViewData())->render();
        }
    }

    public function getHtmlFooter()
    {
        if(!empty($this->viewFooterName)) {
            return view($this->viewFooterName, $this->getViewData())->render();
        }
    }

    public function getHtml()
    {
        if(!empty($this->viewName)) {
            return view($this->viewName, $this->getViewData())->render();
        }

        return '<html></html>';
    }

    public function inline()
    {
        $this->getDoc();

        if($this->paperSize=='ticket') {
            $html = $this->getHtml();
            if(request()->format=='html') return $html;
            return TicketGenerator::make($html, 80, 90);
        }

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = $this->getHtml();
        $htmlHeader = $this->getHtmlHeader();
        $htmlFooter = $this->getHtmlFooter();

        if(request()->format=='html') return $html;
        if(request()->format=='html-header') return $htmlHeader;
        if(request()->format=='html-footer') return $htmlFooter;

        $pdf->loadHTML($html);
        $htmlFooter && $pdf->setOption('footer-html', $htmlFooter);
        $htmlHeader && $pdf->setOption('header-html', $htmlHeader);

        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('footer-line', false);
        $pdf->setOption('margin-bottom', '40mm');

        return $pdf->inline("REPORTE.pdf");
    }

    // DOC

    public function getDoc()
    {
        $resourceKeyName = $this->resource->getKeyName();

        $this->doc = Doc::where('TipoReporte', $this->docTypeReport)
            ->where('IdReporte', $this->resource->$resourceKeyName)
            ->first();

        dd($doc);

        dd('obteer el documento', $this->resource->reporteRecetaFarmacia);
    }
}

