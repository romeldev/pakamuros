<?php

namespace Modules\SISPRO\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\FuenteFinanciamiento;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\SISPRO\Http\Requests\MasivoRequest;
use Modules\SISPRO\Http\Resources\BuzonAtencionResource;
use Modules\SISPRO\Models\Fua;

class MasivoController extends Controller
{
    public function item(Request $request)
    {
        $data = $request->all();

        if($request->IdFua) {
            $fua = Fua::find($request->IdFua);
            return new BuzonAtencionResource($fua->Atencion);
        }

        // return not found
        return response()->json([], 404);
    }

    public function buzon(MasivoRequest $request)
    {
        $dataPendientes = $this->dataPendientes($request);
        $dataGenerados = $this->dataGenerados($request);

        $data = [
            'Pendientes' => BuzonAtencionResource::collection($dataPendientes),
            'Generados' => BuzonAtencionResource::collection($dataGenerados),
        ];

        return response()->json($data);
    }

    public function dataPendientes(MasivoRequest $request)
    {
        $data = Atencion::query()
            ->with([
                'Paciente',
                'Estado',
                'ServicioIngreso',
                'MedicoIngreso',
                'Fua',
                'Fua.FuaResponsable.Empleado',
            ])
            
            ->whereNotNull('FechaEgreso')
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('idFuenteFinanciamiento', FuenteFinanciamiento::SIS)
            ->doesntHave('Fua')
            // ->has('Fua')
            ->when($request->Desde, function ($query, $value) {
                return $query->whereDate('FechaIngreso', '>=', $value);
            })
            ->when($request->Hasta, function ($query, $value) {
                return $query->whereDate('FechaIngreso', '<=', $value);
            })
            ->when($request->IdServicio, function ($query, $value) {
                return $query->where('IdServicioIngreso', $value);
            })
            ->when($request->BuscarPor==='NroCuenta' && $request->BuscarTexto, function ($query) {
                return $query->where('IdCuentaAtencion', request()->BuscarTexto);
            })
            ->orderBy('FechaEgreso', 'desc')
            ->get()
            ;

        return BuzonAtencionResource::collection($data);
    }

    public function dataGenerados(MasivoRequest $request)
    {
        $data = Atencion::query()
            ->with([
                'Paciente',
                'Estado',
                'ServicioIngreso',
                'MedicoIngreso',
                'Fua',
                'Fua.FuaResponsable.Empleado',
            ])
            ->whereNotNull('FechaEgreso')
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('idFuenteFinanciamiento', FuenteFinanciamiento::SIS)
            ->whereHas('Fua', function($query) {
                $query->where('IdResponsableFinal', auth()->id());
            })
            ->when($request->Desde, function ($query, $value) {
                return $query->whereDate('FechaIngreso', '>=', $value);
            })
            ->when($request->Hasta, function ($query, $value) {
                return $query->whereDate('FechaIngreso', '<=', $value);
            })
            ->when($request->IdServicio, function ($query, $value) {
                return $query->where('IdServicioIngreso', $value);
            })
            ->when($request->BuscarPor==='NroCuenta' && $request->BuscarTexto, function ($query) {
                return $query->where('IdCuentaAtencion', request()->BuscarTexto);
            })
            ->orderBy('FechaEgreso', 'desc')
            ->get()
            ;

        return BuzonAtencionResource::collection($data);
    }

    public function generados(Request $request)
    {
        $data = Atencion::query()
            ->with([
                'Paciente',
                'Estado',
                'ServicioIngreso',
                'MedicoIngreso',
                'Fua',
            ])
            
            ->whereNotNull('FechaEgreso')
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('idFuenteFinanciamiento', FuenteFinanciamiento::SIS)
            ->doesntHave('Fua')
            // ->has('Fua')
            ->when($request->Desde, function ($query, $value) {
                return $query->whereDate('FechaIngreso', '>=', $value);
            })
            ->when($request->Hasta, function ($query, $value) {
                return $query->whereDate('FechaIngreso', '<=', $value);
            })
            ->when($request->IdServicio, function ($query, $value) {
                return $query->where('IdServicioIngreso', $value);
            })
            ->when($request->BuscarPor==='NroCuenta' && $request->BuscarTexto, function ($query) {
                return $query->where('IdCuentaAtencion', request()->BuscarTexto);
            })
            ->orderBy('FechaEgreso', 'desc')
            ->get()
            ;

        return BuzonAtencionResource::collection($data);
    }
}
