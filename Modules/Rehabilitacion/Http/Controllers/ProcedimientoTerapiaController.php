<?php

namespace Modules\Rehabilitacion\Http\Controllers;

use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Facturacion\OrdenServicioPago;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\SIGH\Models\Facturacion\ServicioPago;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\ConsultaExterna\Http\Requests\AtencionProcedimientoRequest;
use Modules\ConsultaExterna\Http\Resources\AtencionProcedimientoResource;
use Modules\ConsultaExterna\Models\AdmisionProcedimiento;
use Modules\ConsultaExterna\Models\AtencionProcedimiento;
use Modules\Topico\Http\Requests\ProcedimientoTerapiaRequest;
use Modules\Topico\Http\Resources\ProcedimientoTerapiaResource;
use Modules\Topico\Models\ProcedimientoTerapia;

class ProcedimientoTerapiaController extends Controller
{   
    public function index(Request $request)
    {
        $data = AtencionProcedimiento::query()
            // ->where('Estado', 0)
            ->when($request->IdAtencionProcedimiento, function ($query) use ($request) {
                return $query->where('IdAtencionProcedimiento', $request->IdAtencionProcedimiento);
            })
            ->when(!$request->IdAtencionProcedimiento && $request->IdAtencion, function ($query) use ($request) {
                return $query->where('IdAtencion', $request->IdAtencion);
            })
            ->orderBy('FechaRegistro', 'desc')
            ->paginate($request->itemsPerPage ?? 10);

        return AtencionProcedimientoResource::collection($data);
    }
    public function store(AtencionProcedimientoRequest $request)
    {   
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionProcedimiento = (new AtencionProcedimiento())->saveData($request);
            // return new AtencionProcedimientoResource($atencionProcedimiento);
            DB::connection('sigh')->commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(AtencionProcedimientoRequest $request, AtencionProcedimiento $atencionProcedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $atencionProcedimiento->saveData($request);
            // return new AtencionProcedimientoResource($atencionProcedimiento);
            DB::connection('sigh')->commit();
            return new AtencionProcedimientoResource($atencionProcedimiento);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
    public function show(AtencionProcedimiento $atencionProcedimiento)
    {
        return new AtencionProcedimientoResource($atencionProcedimiento);
    }

    public function destroy(AtencionProcedimiento $atencionProcedimiento)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            // Obtener IDs clave antes de eliminar
            $idAtencion = $atencionProcedimiento->IdAtencion;
            $idProducto = $atencionProcedimiento->IdProducto;
            $idCuentaAtencion = $atencionProcedimiento->atencion->IdCuentaAtencion;
            
            // Obtener fuente de financiamiento de la atención
            $idFuenteFinanciamiento = $atencionProcedimiento->atencion->idFuenteFinanciamiento;
            // dd($idFuenteFinanciamiento );
            // 1. Eliminar en AdmisionProcedimiento (siempre se ejecuta)
            //  dd($idFuenteFinanciamiento, $atencionProcedimiento);
            AdmisionProcedimiento::where('IdAtencion', $idAtencion)
                ->where('IdProducto', $idProducto)
                ->delete();

            // Ejecutar solo para financiamiento = 1
            if ($idFuenteFinanciamiento == 1) {
                // 2. Eliminar en ServicioDespacho (vía OrdenServicio)
                $ordenesIds = OrdenServicio::where('IdCuentaAtencion', $idCuentaAtencion)
                    ->pluck('IdOrden');

                ServicioDespacho::whereIn('idOrden', $ordenesIds)
                    ->where('IdProducto', $idProducto)
                    ->delete();

                // 3. Eliminar en ServicioPago (vía OrdenServicioPago)
                $ordenesPagoIds = OrdenServicioPago::whereIn('idOrden', $ordenesIds)
                    ->pluck('idOrdenPago');

                ServicioPago::whereIn('idOrdenPago', $ordenesPagoIds)
                    ->where('idProducto', $idProducto)
                    ->delete();
            }

            // Eliminar el procedimiento principal
            $deleted = $atencionProcedimiento->deleteData();

            DB::connection('sigh')->commit();
            return response()->json(['success' => true, 'data' => $deleted]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
