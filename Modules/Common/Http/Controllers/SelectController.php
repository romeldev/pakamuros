<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\EstablecimientoNoMinsa;
use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\Select\EstablecimientoNoMinsaResource;
use Modules\Common\Http\Resources\Select\EstablecimientoResource;
use Modules\Common\Http\Resources\Select\ProcedimientosResource;
use Modules\Facturacion\Models\PuntoCarga;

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
        $IdPuntoCarga = $request->IdPuntoCarga;
        $IdTipoFinanciamiento = $request->IdTipoFinanciamiento;
        $servicioCE = $request->IdServicioIngreso;
        $servicioEmer = $request->IdServicio;
        if ($request->findId) {
            $data = CatalogoServicio::find($request->findId);
            return new ProcedimientosResource($data);
        }

        if($request->IdServicioIngreso){ // viene de Admisión (cita)
            $puntoCarga = PuntoCarga::where('idServicio',$request->IdServicioIngreso)->first();
            $IdPuntoCarga = $puntoCarga->IdPuntoCarga;
        }

        if($request->IdServicio){ // viene de evoluciones de emergencia
            $puntoCarga = PuntoCarga::where('idServicio',$request->IdServicio)->first();
            $IdPuntoCarga = $puntoCarga->IdPuntoCarga;
        }

        // dd($servicioCE, $servicioEmer);

        // 99214

        $data = CatalogoServicio::query()
            ->where('EsCPT', 1)
            ->whereHas('Puntos', function ($q) use ($IdPuntoCarga) {
                return $q->where('IdPuntoCarga', $IdPuntoCarga);
            })
            ->whereHas('precios', function ($q) use ($request) {
                $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                ->where(function ($subQ) {
                    $subQ->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', 1);
                });
            })
            ->with(['precios' => function ($q) use ($request) {
                $q->where('IdTipoFinanciamiento', $request->IdTipoFinanciamiento)
                ->where(function ($subQ) {
                    $subQ->where('PrecioUnitario', '>', 0)
                            ->orWhere('SeUsaSinPrecio', 1);
                });
            }])
            ->where(function ($q) use ($request) {
                return $q->where('Nombre', 'like', "%{$request->search}%")
                ->orWhere('Codigo', $request->search);
            })
            ->where('idEstado',1)
            ->orderBy('Nombre')
            ->paginate($request->itemsPerPage ?? 10);

        return ProcedimientosResource::collection($data);
    }
}
