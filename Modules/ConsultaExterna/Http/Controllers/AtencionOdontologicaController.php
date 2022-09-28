<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BancoSangre\Models\Especialista;
use Modules\ConsultaExterna\Http\Resources\Odonto\EvaluacionResource;
use Modules\ConsultaExterna\Models\Odonto\Condicion;
use Modules\ConsultaExterna\Models\Odonto\Evaluacion;
use Modules\ConsultaExterna\Models\Odonto\Odontograma;

class AtencionOdontologicaController extends Controller
{
    public function filter(Request $request)
    {
        $data = [];
        $data['especialistas'] = Especialista::DisplaySelect();
        $data['condiciones'] = Condicion::DisplaySelect();
        return response()->json($data);
    }

    public function records(Request $request)
    {
        $raw = $this->getRecords();
        return EvaluacionResource::collection($raw->paginate());
    }

    private function getRecords()
    {
        $query = Evaluacion::query();

        return $query;
    }

    public function print()
    {
        $odonto = Odontograma::first();
        $data['odontograma'] =  $odonto->original_dientes;
        //dd($data['odontograma']['sup']);
        //return view('pdf.consulta_externa.odonto.demo', $data);
        $pdf = snappy(["title" => "ORDEN HOSPIZACION"]);
        //$pdf->loadHeaderView('pdf.common.header_landscape');
        $pdf->loadView('pdf.consulta_externa.odonto.demo', $data);
        return $pdf->stream();
        //return view('pdf.consulta_externa.odonto.demo');
    }

    public function store(Request $request)
    {
        $evaluacion = Evaluacion::create($request->all());
    }
}
