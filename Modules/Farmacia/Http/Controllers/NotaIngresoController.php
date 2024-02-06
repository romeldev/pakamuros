<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\NotaIngresoResource;
use Modules\Farmacia\Models\FarmMovimiento;
use Modules\Farmacia\Models\FarmMovimientoNotaIngreso;
use Modules\Farmacia\Models\Ingreso;

class NotaIngresoController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);

        return NotaIngresoResource::collection($records);
    }

    public function show(Ingreso $ingreso){
        return response()->json(NotaIngresoResource::make($ingreso));
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        $query = FarmMovimiento::query()
            ->whereHas('notaIngreso')
            ->where('MovTipo', 'E')
            ->with([
                'detalles',
                'notaIngreso',
                'estado',
                'tipoConcepto',
                'tipoDocumento',
                'origen',
                'destino',
            ])
            ->orderBy('FechaCreacion', 'desc');

        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        isset($request->fechaInicio) && $query->whereDate('fechaCreacion', '<=', $request->fechaInicio);
        isset($request->almacenId) && $query->where('idAlmacenDestino', $request->almacenId);
        isset($request->conceptoId) && $query->where('idTipoConcepto', $request->conceptoId);
        isset($request->comprobante) && $query->whereHas('detalles', function ($q) use ($request) {
            $q->where('DocumentoNumero', 'like', "%{$request->comprobante}%");
        });

        return $query;
    }
}
