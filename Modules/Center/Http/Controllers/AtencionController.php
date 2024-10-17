<?php

namespace Modules\Center\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use Modules\Center\Http\Resources\AtencionResource;

class AtencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Atencion::with([
            'TipoServicio',
            'ServicioEgreso',
            'Estado',
            'TramaJson'
        ])
        ->whereNotNull('FechaEgreso')
        ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO);

        $query->when($request->IdTipoServicio, function($q, $value) {
            $q->where('IdTipoServicio', $value);
        });
        $query->when($request->Fecha, function ($q, $value) {
            $q->whereDate('FechaEgreso', $value);
        });
        $query->when($request->IdServicio, function ($q, $value) {
            $q->where('IdServicioEgreso', $value);
        });

        $query->when($request->BuscarPor === 'IdCuenta' && $request->BuscarTexto, function ($query) use ($request) {
            $query->whereCuenta($request->BuscarTexto);
        });

        $query->when($request->Estado > 0, function ($q) use ($request) {
            $q->whereHas('TramaJson', function ($q) use ($request) {
                $q->where('Estado', $request->Estado);
            });
        });

        $query->when($request->Estado === "0", function ($q) {
            $q->doesntHave('TramaJson');
        });

        $query->when($request->BuscarPor === 'NroHistoria' && $request->BuscarTexto, function ($q) use ($request) {
            $q->whereHas('Paciente', function ($q) use ($request) {
                $q->whereNroHistoria($request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor === 'NroArchivo' && $request->BuscarTexto, function ($q) use ($request) {
            $q->whereHas('Paciente', function ($q) use ($request) {
                $q->whereNroArchivo($request->BuscarTexto);
            });
        });

        $query->when($request->BuscarPor === 'Apellidos' && $request->BuscarTexto, function ($q) use ($request) {
            $q->whereHas('Paciente', function ($q) use ($request) {
                $q->whereLikeFullname($request->BuscarTexto);
            });
        });

        $data = $query
            ->orderBy('FechaIngreso', 'desc')
            ->orderBy('HoraIngreso', 'desc')
            ->paginate($request->itemsPerPage ?? 10);


        dd($data);


        return AtencionResource::collection($data);
    }
}
