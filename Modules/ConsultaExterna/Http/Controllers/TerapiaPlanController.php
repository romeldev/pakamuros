<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\ConsultaExterna\Http\Resources\TerapiaPlanResource;
use Modules\ConsultaExterna\Http\Requests\TerapiaPlanRequest;
use Modules\ConsultaExterna\Models\TerapiaPlan;

class TerapiaPlanController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'IdAtencion' => 'required|integer',
        ]);
        if ($validator->fails()) return response()->json($validator->errors(), 422);

        $data = TerapiaPlan::where('IdAtencion', $request->IdAtencion)
            ->with([
                'Medico.Empleado',
                'Servicio',
                'Terapias.TipoTerapia'
            ])
            ->orderBy('Fecha', 'desc')
            ->get();

        return TerapiaPlanResource::collection($data);
    }

    public function store(TerapiaPlanRequest $request)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaPlan = (new TerapiaPlan())->saveData($request);
            // return new TerapiaPlanResource($terapiaPlan);
            DB::connection()->commit();
            return new TerapiaPlanResource($terapiaPlan);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(TerapiaPlan $terapiaPlan)
    {
        return new TerapiaPlanResource($terapiaPlan);
    }

    public function update(TerapiaPlanRequest $request, TerapiaPlan $terapiaPlan)
    {
        DB::connection()->beginTransaction();
        try {
            $terapiaPlan->saveData($request);
            // return new TerapiaPlanResource($terapiaPlan);
            DB::connection()->commit();
            return new TerapiaPlanResource($terapiaPlan);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function destroy(TerapiaPlan $terapiaPlan)
    {
        DB::connection()->beginTransaction();
        try {
            $deleted = $terapiaPlan->deleteData();
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection()->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection()->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function report(TerapiaPlan $terapiaPlan)
    {
        $viewHeader = view('reports.common.header')->render();
        // return $viewHeader;

        $view = view('consultaexterna::reports.terapiaPlan.report', compact('terapiaPlan'))->render();
        // return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', $viewHeader);
        $pdf->loadHTML($view);
        return $pdf->inline();
    }
}
