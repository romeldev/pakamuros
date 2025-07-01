<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Request;
use Modules\Susalud\Http\Requests\ConsultaAseguradoCodigoRequest;
use Modules\Susalud\Http\Requests\ConsultaAseguradoRequest;
use Modules\Susalud\Http\Requests\ConsultaSegurosRequest;
use Modules\Susalud\Http\Requests\IdentificaEntidadRequest;
use Modules\Susalud\Http\Requests\RegistraLogRequest;
use Modules\Susalud\Http\Requests\SolicitaAutorizacionRequest;
use Modules\Susalud\Http\Resources\ConsultaAseguradoResource;
use Modules\Susalud\Http\Resources\ConsultaSegurosResource;
use Modules\Susalud\Services\AttachService;
use Modules\Susalud\Services\Siteds\ConsultaAseguradoCodigoService;
use Modules\Susalud\Services\Siteds\ConsultaAseguradoService;
use Modules\Susalud\Services\Siteds\ConsultaCatalogosService;
use Modules\Susalud\Services\Siteds\ConsultaSegurosService;
use Modules\Susalud\Services\Siteds\IdentificaEntidadService;
use Modules\Susalud\Services\Siteds\RegistraLogService;
use Modules\Susalud\Services\Siteds\SolicitaAutorizacionService;

class SitedsController extends Controller
{
    protected AttachService $attachService;

    public function __construct(AttachService $attachService)
    {
        $this->attachService = $attachService;
    }

    public function identificaEntidad(IdentificaEntidadRequest $request, IdentificaEntidadService $service)
    {
        return $service->send($request);
    }

    public function consultaSeguros(ConsultaSegurosRequest $request, ConsultaSegurosService $service)
    {
        $data = $service->send($request);
        $detalles = $this->attachService->consultaSegurosDetalles($data['detalles'] ?? []);
        return ConsultaSegurosResource::collection($detalles);
    }

    public function consultaAsegurado(ConsultaAseguradoRequest $request, ConsultaAseguradoService $service)
    {
        $data = $service->send($request);
        $detalles = $this->attachService->consultaAseguradoDetalles($data['detalles'] ?? []);
        return ConsultaAseguradoResource::collection($detalles);
    }

    public function consultaAseguradoCodigo(ConsultaAseguradoCodigoRequest $request, ConsultaAseguradoCodigoService $service)
    {
        return $service->send($request);
    }

    public function solicitaAutorizacion(SolicitaAutorizacionRequest $request, SolicitaAutorizacionService $service)
    {
        return $service->send($request);
    }

    public function registraLog(RegistraLogRequest $request, RegistraLogService $service)
    {
        return $service->send($request);
    }

    public function consultaCatalogos(Request $request, ConsultaCatalogosService $service)
    {
        return $service->send($request);
    }
}