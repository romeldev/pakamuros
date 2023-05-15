<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\ConsultaExterna\Http\Resources\TerapiaSesionResource;
use Modules\ConsultaExterna\Http\Requests\TerapiaSesionRequest;
use Modules\ConsultaExterna\Http\Requests\TerapiaSesionSVRequest;
use Modules\ConsultaExterna\Http\Resources\TerapiaOrdenResource;
use Modules\ConsultaExterna\Http\Resources\TerapiaDetalleResource;
use Modules\ConsultaExterna\Models\TerapiaDetalle;
use Modules\ConsultaExterna\Models\TerapiaOrden;
use Modules\ConsultaExterna\Models\TerapiaSesion;

class TerapiaSesionController extends Controller
{
    public function ordenes(Request $request)
    {
        $data = TerapiaOrden::query()
        ->with([
            'TerapiaPlan',
            'Terapia.TipoTerapia',
            'Sesiones',
            'Atencion',
        ])
        ->paginate($request->itemsPerPage?? 10);

        return TerapiaOrdenResource::collection($data);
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

        $data = TerapiaSesion::where('IdAtencion', $request->IdAtencion)
            ->with([
                'Empleado',
                'Terapia.TipoTerapia'
            ])
            ->orderBy('Fecha', 'desc')
            ->get();

        return TerapiaSesionResource::collection($data);
    }

    public function store(TerapiaSesionRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaSesion = (new TerapiaSesion())->saveData($request);
            // return new TerapiaSesionResource($terapiaSesion);
            DB::connection()->commit();
            return new TerapiaSesionResource($terapiaSesion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(TerapiaSesion $terapiaSesion)
    {
        return new TerapiaSesionResource($terapiaSesion);
    }

    public function update(TerapiaSesionRequest $request, TerapiaSesion $terapiaSesion)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaSesion->saveData($request);
            // return new TerapiaSesionResource($terapiaSesion);
            DB::connection()->commit();
            return new TerapiaSesionResource($terapiaSesion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(TerapiaSesion $terapiaSesion)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $terapiaSesion->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function report(TerapiaSesion $terapiaSesion)
    {
        $viewHeader = view('reports.common.header')->render();
        // return $viewHeader;

        $view = view('consultaexterna::reports.terapiaSesion.report', compact('terapiaSesion'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }

    public function storeSV(TerapiaSesionSVRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaSesion = (new TerapiaSesion())->saveSV($request);
            // return new TerapiaSesionResource($terapiaSesion);
            DB::connection()->commit();
            return new TerapiaSesionResource($terapiaSesion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function updateSV(TerapiaSesionSVRequest $request, TerapiaSesion $terapiaSesion)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaSesion->saveSV($request);
            // return new TerapiaSesionResource($terapiaSesion);
            DB::connection()->commit();
            return new TerapiaSesionResource($terapiaSesion);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
