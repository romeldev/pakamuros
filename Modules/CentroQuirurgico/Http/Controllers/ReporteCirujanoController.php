<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\ReporteCirujanoRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteCirujanoResource;
use Modules\CentroQuirurgico\Models\ReporteCirujano;

class ReporteCirujanoController extends Controller
{
    public function index(Request $request)
    {
        $data = ReporteCirujano::query()
            ->with([
                'Atencion.Paciente',
                'Sala',
                'Especialidad',
                'TipoAnestesia',
                'Diagnosticos',
                'Procedimientos',
                'Cirujanos',
                'Anestesiologos',
            ])
            ->orderBy('IdSala')
            ->orderBy('IdReporteCirujano')
            ->paginate($request->itemsPerPage?? 10);

        return ReporteCirujanoResource::collection($data);
    }

    public function store(ReporteCirujanoRequest $request)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano = (new ReporteCirujano())->saveData($request);
            $reporteCirujano->load([
                'ReporteCirujanoDiagnosticos.Diagnostico',
                'ReporteCirujanoProcedimientos.Procedimiento',
                'ReporteCirujanoDrenajes.Drenaje',
            ]);
            // return new ReporteCirujanoResource($reporteCirujano);
            DB::commit();
            return new ReporteCirujanoResource($reporteCirujano);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function update(ReporteCirujanoRequest $request, ReporteCirujano $reporteCirujano)
    {
        DB::beginTransaction();
        try {
            $reporteCirujano->saveData($request);
            // return new ReporteCirujanoResource($reporteCirujano);
            DB::commit();
            return new ReporteCirujanoResource($reporteCirujano);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(ReporteCirujano $reporteCirujano)
    {
        return new ReporteCirujanoResource($reporteCirujano);
    }

    public function destroy(ReporteCirujano $reporteCirujano)
    {
        DB::beginTransaction();
        try {
            $deleted = $reporteCirujano->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    // public function reporte(ReporteCirujano $ReporteCirujano)
    // {
    //     $path = 'C:\Users\romel\OneDrive\Documentos\ConstanciasPago230007601500.pdf';

    //     // ver pdf en el navegador
    //     return response()->file($path);
    // }


    public function reporte(Request $request, ReporteCirujano $reporteCirujano)
    {
        $reporte = $reporteCirujano;

        $view = view('centroquirurgico::reports.reporte-chequeo-pre-sop', compact('reporte'))->render();

        if($request->format=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-left', '5mm');
        $pdf->setOption('margin-right', '5mm');
        $pdf->setOption('margin-bottom', '20');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('header-html', view('common::reports.partials.header')->render());
        $pdf->loadHTML($view);
        return $pdf->inline("Reporte Anestesiologo {$reporte->IdReporteAc}.pdf");
    }

}
