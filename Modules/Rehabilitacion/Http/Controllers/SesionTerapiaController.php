<?php

namespace Modules\Rehabilitacion\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Rehabilitacion\Http\Requests\SesionTerapiaEjecucionRequest;
use Modules\Rehabilitacion\Http\Requests\SesionTerapiaEjecucionTerapia;
use Modules\Rehabilitacion\Http\Resources\SesionTerapiaResource;
use Modules\Rehabilitacion\Http\Requests\SesionTerapiaRequest;
use Modules\Rehabilitacion\Http\Requests\SesionTerapiaSVRequest;
use Modules\Rehabilitacion\Http\Requests\SesionTerapiaUpdateRequest;
use Modules\Rehabilitacion\Http\Resources\OrdenTerapiaResource;
use Modules\Rehabilitacion\Http\Resources\TerapiaDetalleResource;
use Modules\Rehabilitacion\Models\TerapiaDetalle;
use Modules\Rehabilitacion\Models\OrdenTerapia;
use Modules\Rehabilitacion\Models\SesionTerapia;

class SesionTerapiaController extends Controller
{
    public function ordenes(Request $request)
    {
        $data = OrdenTerapia::query()
        ->with([
            'TerapiaPlan',
            'Terapia.TipoTerapia',
            'Sesiones',
            'Atencion',
        ])
        ->paginate($request->itemsPerPage?? 10);

        return OrdenTerapiaResource::collection($data);
    }

    public function ordenInfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdOrden' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = TerapiaDetalle::query()
        ->where([
            'IdAtencionTerapia' => $request->IdAtencionTerapia,
            'IdTerapia' => $request->IdTerapia,
        ])
        ->with([
            'Atencion.Diagnosticos.Diagnostico',
            'Atencion.Diagnosticos.SubclasificacionDx',
            'Terapia.TipoTerapia',
            'Sesiones.Empleado',
        ])
        ->orderBy('IdSesion', 'desc')
        ->first();


        return new TerapiaDetalleResource($data);
    }

    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = SesionTerapia::where('IdAtencion', $request->IdAtencion)
            ->with([
                'Empleado',
                'Terapia.TipoTerapia'
            ])
            ->orderBy('Fecha', 'desc')
            ->get();

        return SesionTerapiaResource::collection($data);
    }

    public function store(SesionTerapiaRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $sesionTerapia = (new SesionTerapia())->saveData($request);
            // return new SesionTerapiaResource($sesionTerapia);
            DB::connection()->commit();
            return new SesionTerapiaResource($sesionTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(SesionTerapia $sesionTerapia)
    {
        return new SesionTerapiaResource($sesionTerapia);
    }

    public function destroy(SesionTerapia $sesionTerapia)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $sesionTerapia->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function report(SesionTerapia $sesionTerapia)
    {
        $viewHeader = view('reports.common.header')->render();
        // return $viewHeader;

        $view = view('consultaexterna::reports.sesionTerapia.report', compact('sesionTerapia'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function storeTriaje(SesionTerapiaSVRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $sesionTerapia = (new SesionTerapia())->saveSV($request);
            // return new SesionTerapiaResource($sesionTerapia);
            DB::connection()->commit();
            return new SesionTerapiaResource($sesionTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateTriaje(SesionTerapiaSVRequest $request, SesionTerapia $sesionTerapia)
    {
        DB::connection()->beginTransaction();
        try {
            $sesionTerapia->saveSV($request);
            // return new SesionTerapiaResource($sesionTerapia);
            DB::connection()->commit();
            return new SesionTerapiaResource($sesionTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function storeEjecucion(SesionTerapiaEjecucionRequest $request, SesionTerapia $sesionTerapia)
    {
        DB::connection()->beginTransaction();
        try {
            $sesionTerapia->update([
                'FechaEjecucion' => $request->FechaEjecucion,
                'Comentario' => $request->Comentario,
                'Estado' => SesionTerapia::ESTADO_EJECUTADO,
                'IdEmpleado' => auth()->id(),
            ]);
            // return new SesionTerapiaResource($sesionTerapia);
            DB::connection()->commit();
            return new SesionTerapiaResource($sesionTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroyEjecucion(SesionTerapia $sesionTerapia)
    {
        DB::connection()->beginTransaction();
        try {
            $sesionTerapia->update([
                'Comentario' => null,
                'Estado' => $sesionTerapia->SignosVitales? SesionTerapia::ESTADO_REGISTRADO: SesionTerapia::ESTADO_CANCELADO,
                'IdEmpleado' => null,
            ]);
            // return new SesionTerapiaResource($sesionTerapia);
            DB::connection()->commit();
            return new SesionTerapiaResource($sesionTerapia);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
