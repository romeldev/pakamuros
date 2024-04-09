<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\ReporteAnestesiologoRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteAnestesiologoResource;
use Modules\CentroQuirurgico\Http\Resources\ReporteAnestesiologoShowResource;
use Modules\CentroQuirurgico\Models\ReporteAnestesiologo;

class ReporteAnestesiologoController extends Controller
{
    public function index(Request $request)
    {
        $data = ReporteAnestesiologo::query()
            ->when($request->Descripcion, function ($query, $value) {
                return $query->where('Descripcion', 'like', "%$value%");
            })
            ->orderBy('Descripcion')
            ->paginate($request->itemsPerPage?? 10);

        return ReporteAnestesiologoResource::collection($data);
    }

    public function store(ReporteAnestesiologoRequest $request)
    {
        DB::beginTransaction();
        try {
            $reporteAnestesiologo = (new ReporteAnestesiologo())->saveData($request);
            // return new ReporteAnestesiologoResource($reporteAnestesiologo);
            DB::commit();
            return new ReporteAnestesiologoResource($reporteAnestesiologo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReporteAnestesiologoRequest $request, ReporteAnestesiologo $reporteAnestesiologo)
    {
        DB::beginTransaction();
        try {
            $reporteAnestesiologo->saveData($request);
            // return new ReporteAnestesiologoResource($reporteAnestesiologo);
            DB::commit();
            return new ReporteAnestesiologoResource($reporteAnestesiologo);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(ReporteAnestesiologo $reporteAnestesiologo)
    {
        return new ReporteAnestesiologoResource($reporteAnestesiologo);
    }

    public function destroy(ReporteAnestesiologo $reporteAnestesiologo)
    {
        DB::beginTransaction();
        try {
            $deleted = $reporteAnestesiologo->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }


    public function report(Request $request, ReporteAnestesiologo $reporteAnestesiologo)
    {
        $reporte = $reporteAnestesiologo;

        $view = view('centroquirurgico::reports.reporte-anestesiologo', compact('reporte'))->render();

        if($request->format=='html') return $view;


        $pdf = \App::make('snappy.pdf.wrapper');
        // $pdf->setOption('margin-top', '5mm');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '0');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('common::reports.partials.header')->render());
        $pdf->loadHTML($view);

        return $pdf->inline("Reporte Anestesiologo {$reporte->IdReporteAc}.pdf");

        // $pdf = \App::make('snappy.pdf.wrapper');
        // $pdf->setOption('margin-top', '30mm');
        // $pdf->setOption('header-html', view('common::reports.partials.header')->render());
        // return $pdf->inline();
    }


    public function calcReport(Request $request)
    {
        $reporteAnestesiologo = (new ReporteAnestesiologo())->calcReport($request->IdProgramacion);

        return new ReporteAnestesiologoShowResource($reporteAnestesiologo);
    }
}
