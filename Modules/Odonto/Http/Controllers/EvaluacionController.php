<?php

namespace Modules\Odonto\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\Odonto\Http\Resources\EvaluacionShowResource;
use Modules\Odonto\Models\Evaluacion;
use Modules\Odonto\Models\Odontograma;

class EvaluacionController extends Controller
{
    public function show(Evaluacion $evaluacion)
    {
        return response()->json(new EvaluacionShowResource($evaluacion));
    }

    public function formato(Evaluacion $evaluacion)
    {
        // dd($evaluacion->conteoCondicionesDientes);
        $odonto = Odontograma::first();
        $pdf = snappy([
            "title" => "FICHA EVALUCIÓN ODONTOLÓGICA",
            "page-size" => "A4",
            "margin-top" => "25mm",
            "margin-bottom" => "0mm",
            "margin-right" => "6mm",
            "margin-left" => "6mm",
        ]);
        $pdf->loadHeaderView('pdf.common.snappy.header_landscape');
        // return view('odonto::evaluacion.evaluacion', compact('evaluacion'));
        $pdf->loadView('odonto::evaluacion.evaluacion', compact('evaluacion'), [], true);
        return $pdf->stream();
    }
}
