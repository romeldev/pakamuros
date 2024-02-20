<?php

namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\NotaIngreso\NotaIngresoResource;
use Modules\Farmacia\Http\Resources\NotaIngreso\NotaIngresoShowResource;
use Modules\Farmacia\Models\FarmMovimiento;
use Modules\Farmacia\Models\MovIngreso;

class NotaIngresoController extends Controller
{
    public function index(Request $request)
    {
        $records = $this->getData($request)->paginate($request->per_page ?? 10);

        return NotaIngresoResource::collection($records);
    }

    public function show(MovIngreso $ingreso)
    {
        $ingreso->load([
            'detalles.bien.saldos',
            'notaIngreso.atencion.cuenta',
            'estado',
            'tipoConcepto',
            'tipoDocumento',
            'origen',
            'destino',
            'documentoView.comprobante'
        ]);
        return response()->json(NotaIngresoShowResource::make($ingreso));
    }

    public function store(Request $request)
    {
        $ingreso = MovIngreso::store($request);
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        $query = FarmMovimiento::query()
            ->whereHas('notaIngreso')
            ->whereHas('destino', function ($q) {
                $q->where('idTipoLocales', 'F');
            })
            ->where('MovTipo', 'E')
            ->with([
                // 'documentoView',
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
        isset($request->movNumero) && $query->where('MovNumero', $request->movNumero);
        isset($request->conceptoId) && $query->where('idTipoConcepto', $request->conceptoId);
        isset($request->documentoNumero) && $query->where('DocumentoNumero', $request->documentoNumero);
        isset($request->comprobante) && $query->whereHas('detalles', function ($q) use ($request) {
            $q->where('DocumentoNumero', 'like', "%{$request->comprobante}%");
        });

        return $query;
    }
}
