<?php

namespace Modules\Common\Http\Controllers;

use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\EstablecimientoNoMinsa;
use App\SIGH\Models\Maestra\TipoReferencia;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Common\Http\Resources\Select\EstablecimientoNoMinsaResource;
use Modules\Common\Http\Resources\Select\EstablecimientoResource;

class SelectController extends Controller
{
    public function establecimientos(Request $request)
    {
        if($request->IdTipoReferencia==TipoReferencia::MINSA) {
            $data = Establecimiento::query()
                ->with(['Distrito'])
                ->when(ctype_digit($request->search), function ($query) use($request) {
                    return $query->where('Codigo', $request->search);
                }, function ($query) use($request) {
                    return $query->where('Nombre', 'like', "%{$request->search}%");
                })
                ->paginate($request->itemsPerPage?? 10);

            return EstablecimientoResource::collection($data);
        }

        if($request->IdTipoReferencia==TipoReferencia::NO_MINSA) {
            $data = EstablecimientoNoMinsa::query()
                ->with(['Distrito'])
                ->when(ctype_digit($request->search), function ($query) use($request) {
                    return $query->where('Codigo', $request->search);
                }, function ($query) use($request) {
                    return $query->where('Nombre', 'like', "%{$request->search}%");
                })
                ->paginate($request->itemsPerPage?? 10);

            return EstablecimientoNoMinsaResource::collection($data);
        }

        return EstablecimientoNoMinsaResource::collection([]);
    }
}
