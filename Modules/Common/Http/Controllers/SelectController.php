<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\EstablecimientoNoMinsa;
use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\Select\DiagnosticoResource;
use Modules\Common\Http\Resources\Select\EstablecimientoNoMinsaResource;
use Modules\Common\Http\Resources\Select\EstablecimientoResource;
use Modules\Common\Http\Resources\Select\ProcedimientosResource;

class SelectController extends Controller
{
    public function establecimientos(Request $request)
    {
        if ($request->IdTipoReferencia == TipoReferencia::MINSA) {
            $data = Establecimiento::query()
                ->with(['Distrito'])
                ->when(ctype_digit($request->search), function ($query) use ($request) {
                    return $query->where('Codigo', $request->search);
                }, function ($query) use ($request) {
                    return $query->where('Nombre', 'like', "%{$request->search}%");
                })
                ->when($request->IdEstablecimiento, function ($q) use ($request) {
                    $q->where('IdEstablecimiento', $request->IdEstablecimiento);
                })
                ->paginate($request->itemsPerPage ?? 10);

            return EstablecimientoResource::collection($data);
        }

        if ($request->IdTipoReferencia == TipoReferencia::NO_MINSA) {
            $data = EstablecimientoNoMinsa::query()
                ->with(['Distrito'])
                ->when(ctype_digit($request->search), function ($query) use ($request) {
                    return $query->where('Codigo', $request->search);
                }, function ($query) use ($request) {
                    return $query->where('Nombre', 'like', "%{$request->search}%");
                })
                ->when($request->IdEstablecimiento, function ($q) use ($request) {
                    $q->where('IdEstablecimiento', $request->IdEstablecimiento);
                })
                ->paginate($request->itemsPerPage ?? 10);

            return EstablecimientoNoMinsaResource::collection($data);
        }

        return EstablecimientoNoMinsaResource::collection([]);
    }

    public function procedimientos(Request $request)
    {

        if ($request->findId) {
            $data = CatalogoServicio::find($request->findId);
            return new ProcedimientosResource($data);
        }


        $data = CatalogoServicio::query()
            ->where('EsCPT', 1)
            ->whereHas('Puntos', function ($q) use ($request) {
                return $q->where('IdPuntoCarga', $request->IdPuntoCarga);
            })
            ->whereHas('Precios', function ($q) use ($request) {
                return $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                    ->where(function ($q) {
                        return $q->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', 1);
                    });
            })
            ->with(['Precios' => function ($q) use ($request) {
                return $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento);
            }])
            ->where(function ($q) use ($request) {
                return $q->where('Nombre', 'like', "%{$request->search}%")
                ->orWhere('Codigo', $request->search);
            })
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return ProcedimientosResource::collection($data);
    }


    public function diagnosticos(Request $request)
    {
        $data = Diagnostico::query()
            ->when($request->firstBy && $request->firstText, function($q) use($request) {
                return $q->where('CodigoCIE10', $request->firstText);
            }, function($q) use ($request) {
                return $q->where('Descripcion', 'like', "%{$request->search}%");
            })
            ->paginate(10);

        return DiagnosticoResource::collection($data);
    }
}
