<?php

namespace Modules\AnatoPatologia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AnatoPatologia\Http\Resources\InformesResource;
use Modules\AnatoPatologia\Models\Informes;

class ResultadosController extends Controller
{
    public function index(Request $request)
    {
        $data = Informes::with([
                'solicitudes.solicitudAnato', // Cargar Solicitud y TipoSolicitud
                'detalleCervicalInf', // Cargar DetalleCervicalInforme si existe
            ])
            ->when($request->IdInforme, function ($query) use ($request) {
                return $query->where('IdInforme', $request->IdInforme); // Corregido
            })
            // ->when(!$request->IdSolicitud && $request->IdAtencion, function ($query) use ($request) {
            //     return $query->where('IdAtencion', $request->IdAtencion);
            // })
            ->when($request->IdAtencion, function ($query) use ($request) {
                // Filtra los informes que pertenecen a las solicitudes de la atención especificada
                return $query->whereHas('solicitudes', function ($subQuery) use ($request) {
                    $subQuery->where('IdAtencion', $request->IdAtencion);
                });
            })

            ->paginate($request->itemsPerPage ?? 10);

        return InformesResource::collection($data);
    }

    public function show(Informes $informe)
    {
        return new InformesResource($informe);
    }


}
