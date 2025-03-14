<?php

namespace Modules\CentroQuirurgico\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\CentroQuirurgico\Http\Requests\ReporteChequeoPreSopRequest;
use Modules\CentroQuirurgico\Http\Resources\ReporteChequeoPreSopResource;
use Modules\CentroQuirurgico\Models\ReporteChequeoPreSop;

class ReporteChequeoPreSopController extends Controller
{
    public function index(Request $request)
    {
        $data = ReporteChequeoPreSop::query()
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
            ->orderBy('IdReporteChequeoPreSop')
            ->paginate($request->itemsPerPage?? 10);

        return ReporteChequeoPreSopResource::collection($data);
    }

    // public function store(ReporteChequeoPreSopRequest $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $reporteChequeoPreSop = (new ReporteChequeoPreSop())->saveData($request);
    //         // return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
    //         DB::commit();
    //         return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
    public function store(ReporteChequeoPreSopRequest $request)
    {
        DB::beginTransaction();
        try {
            // Guardar el chequeo preoperatorio
            $reporteChequeoPreSop = (new ReporteChequeoPreSop())->saveData($request);

            // Cargar la relación programacion para asegurarnos de que se incluya
            $reporteChequeoPreSop->load('programacion');

            DB::commit();

            // Retornar el recurso con la relación programacion cargada
            return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al guardar el chequeo preoperatorio',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function update(ReporteChequeoPreSopRequest $request, ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        DB::beginTransaction();
        try {
            $reporteChequeoPreSop->saveData($request);
            // return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
            DB::commit();
            return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    public function show(ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        return new ReporteChequeoPreSopResource($reporteChequeoPreSop);
    }

    public function destroy(ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        DB::beginTransaction();
        try {
            $deleted = $reporteChequeoPreSop->deleteData();
            // return response()->json(['deleted' => $deleted]);
            DB::commit();
            return response()->json(['deleted' => $deleted]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    // public function reporte(ReporteChequeoPreSop $ReporteChequeoPreSop)
    // {
    //     $path = 'C:\Users\romel\OneDrive\Documentos\ConstanciasPago230007601500.pdf';

    //     // ver pdf en el navegador
    //     return response()->file($path);
    // }


    public function reporte(Request $request, ReporteChequeoPreSop $reporteChequeoPreSop)
    {
        $reporte = $reporteChequeoPreSop;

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
