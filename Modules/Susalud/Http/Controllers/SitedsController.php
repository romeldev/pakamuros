<?php

namespace Modules\Susalud\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Request;
use Modules\Susalud\Http\Requests\ConsultaAseguradoCodigoRequest;
use Modules\Susalud\Http\Requests\ConsultaAseguradoRequest;
use Modules\Susalud\Http\Requests\ConsultaRegafiRequest;
use Modules\Susalud\Http\Requests\IdentificaEntidadRequest;
use Modules\Susalud\Http\Requests\RegistraLogRequest;
use Modules\Susalud\Http\Requests\SolicitaAutorizacionRequest;
use Modules\Susalud\Http\Resources\AcreditacionResource;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\Siteds\ConsultaAseguradoCodigoService;
use Modules\Susalud\Services\Siteds\ConsultaAseguradoService;
use Modules\Susalud\Services\Siteds\ConsultaCatalogosService;
use Modules\Susalud\Services\Siteds\ConsultaRegafiService;
use Modules\Susalud\Services\Siteds\IdentificaEntidadService;
use Modules\Susalud\Services\Siteds\RegistraLogService;
use Modules\Susalud\Services\Siteds\SolicitaAutorizacionService;
use Modules\Susalud\Services\AcreditacionService;

class SitedsController extends Controller
{
    public function identificaEntidad(IdentificaEntidadRequest $request, IdentificaEntidadService $service)
    {
        return $service->send($request->toArray());
    }

    public function consultaRegafi(ConsultaRegafiRequest $request, ConsultaRegafiService $service)
    {
        $data = $service->send($request->toArray(), true);
        return response()->json(['data' => $data]);
    }

    public function consultaAsegurado(ConsultaAseguradoRequest $request, ConsultaAseguradoService $service)
    {
        $data = $service->send($request->toArray(), true);
        return response()->json(['data' => $data]);
    }

    public function consultaAseguradoCodigo(ConsultaAseguradoCodigoRequest $request, ConsultaAseguradoCodigoService $service)
    {
        // dd('ConsultaAseguradoCodigoController', $request->toArray());
        $data = $service->send($request->toArray(), true);
        return response()->json(['data' => $data]);
    }

    public function solicitaAutorizacion(
        SolicitaAutorizacionRequest $request,
        SolicitaAutorizacionService $service,
        AcreditacionService $acreditacionService
    ) {
        $data = $service->send($request->toArray(), true);

        if($request->idAcreditacion) {
            // se envia una acreditacion supervisada
            $acreditacionReq = Acreditacion::find($request->idAcreditacion);
        }else {
            // crear solicitud de acreditacion a partir de la solicitud de autorizacion
            $acreditacionReq = $acreditacionService->registerRequestFormSol($request->toArray());
        }

        // registrar respuesta de acreditacion
        $acreditacionRes = $acreditacionService->registerResponse(
            $acreditacionReq->ID,
            $data,
            $request->toArray()
        );

        return new AcreditacionResource($acreditacionRes);
    }

    public function registraLog(RegistraLogRequest $request, RegistraLogService $service)
    {
        $data = $service->send($request->toArray());
        return response()->json(['data' => $data]);
    }

    public function consultaCatalogos(Request $request, ConsultaCatalogosService $service)
    {
        $data = $service->send($request);
        return response()->json(['data' => $data]);
    }
}
