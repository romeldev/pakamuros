<?php

namespace Modules\Farmacia\Http\Controllers;

use App\Models\Facturacion\FarmMovimientoVenta;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Farmacia\Http\Resources\VentaResource;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->getData($request);
        return VentaResource::collection($query->paginate($request->per_page));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('farmacia::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('farmacia::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('farmacia::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }

    private function getData($request): \Illuminate\Database\Eloquent\Builder
    {
        ini_set('memory_limit', '-1');
        $query = FarmMovimientoVenta::with([
            "preventa",
            "paciente",
            "movimiento",
            "tipoFinanciamiento"
        ])->OrderBy('movNumero', 'desc');

        isset($request->idCuenta) && $query->where('idCuentaAtencion', $request->idCuenta);
        isset($request->fechaInicio) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->whereDate('fechaCreacion', '>=', $request->fechaInicio);
        });
        isset($request->fechaFin) && $query->whereHas('movimiento', function ($q) use ($request) {
            $q->whereDate('fechaCreacion', '<=', $request->fechaFin);
        });
        isset($request->hc) && $query->whereHas('paciente', function ($q) use ($request) {
            $q->where('NroHistoriaClinica', $request->hc);
        });

        return $query;
    }
}
