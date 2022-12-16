<?php

namespace Modules\ConsultaExterna\Http\Controllers\Odonto;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Models\Especialista;
use Modules\ConsultaExterna\Http\Requests\Odonto\EvaluacionRequest;
use Modules\ConsultaExterna\Http\Resources\Odonto\EvaluacionCRUDResource;
use Modules\ConsultaExterna\Http\Resources\Odonto\EvaluacionResource;
use Modules\ConsultaExterna\Models\Odonto\Condicion;
use Modules\ConsultaExterna\Models\Odonto\CondicionDiente;
use Modules\ConsultaExterna\Models\Odonto\Evaluacion;
use Modules\ConsultaExterna\Models\Odonto\Odontograma;
use Modules\ConsultaExterna\Models\Odonto\RiesgoCaries;

class EvaluacionController extends Controller
{
    public function filter(Request $request)
    {
        $data = [];
        $data['especialistas'] = Especialista::DisplaySelect();
        $data['condiciones'] = Condicion::DisplaySelect();
        return response()->json($data);
    }

    public function store(EvaluacionRequest $request)
    {
        DB::beginTransaction();
        try {
            $riesgoCariesIniRaw = $request->riesgo_caries_ini;
            $riesgoCariesFinRaw = $request->riesgo_caries_fin;
            $factCatTratamientosRaw = $request->factCatTratamientos;
            $riesgoCariesIni = RiesgoCaries::storeOrUpdate($riesgoCariesIniRaw);
            $riesgoCariesFin = RiesgoCaries::storeOrUpdate($riesgoCariesFinRaw);
            $evaluacion = Evaluacion::create($request->all());
            //dd($factCatTratamientos);
            $evaluacion->syncDiagnosticos($request->diagnosticos);
            $evaluacion->syncFactCatTratamientos($factCatTratamientosRaw);
            $evaluacion->riesgo_caries_ini_id = $riesgoCariesIni->id;
            $evaluacion->riesgo_caries_fin_id = $riesgoCariesFin->id;
            $evaluacion->save();
            $dientesIni = $request->dientesIniciales;
            CondicionDiente::storeCondicionesDientes($dientesIni, $evaluacion->id);
            auditStore('ce_odont_evaluaciones','Registrar', $evaluacion->id,$evaluacion->toJson(), false);
            DB::commit();
            return new EvaluacionCRUDResource($evaluacion);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function update(Evaluacion $evaluacion, EvaluacionRequest $request)
    {
        DB::beginTransaction();
        try {
            $riesgoCariesRaw = $request->riesgo_caries_fin;
            $factCatTratamientos = $request->factCatTratamientos;
            $riesgoCaries = RiesgoCaries::storeOrUpdate($riesgoCariesRaw);
            $evaluacion->riesgo_caries_fin_id = $riesgoCaries->id;
            $evaluacion->observaciones = $request->observaciones;
            $evaluacion->save();
            $evaluacion->syncFactCatTratamientos($factCatTratamientos);
            //$dientesIni = $request->dientesActuales;
           // $this->storeCondicionesDientes($dientesIni, $evaluacion->id,666);
            auditStore('ce_odont_evaluaciones','Actualizar', $evaluacion->id,json_encode($riesgoCaries), false);
            DB::commit();
            return new EvaluacionCRUDResource($evaluacion);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function crudResource(Evaluacion $evaluacion)
    {
        return new EvaluacionCRUDResource($evaluacion);
    }

    public function print(Evaluacion $evaluacion, Request $request)
    {
        $odonto = Odontograma::first();
        $data['odontograma'] =  $odonto->original_dientes;
        $data['evaluacion'] = ((new EvaluacionCRUDResource($evaluacion))->response()->getData(true))['data'];
        $pdf = snappy([
            "title" => "FICHA EVALUCIÓN ODONTOLÓGICA",
            "page-size" => "A4",
            "margin-top" => "25mm",
            "margin-bottom" => "0mm",
            "margin-right" => "6mm",
            "margin-left" => "6mm",
        ]);
        if ($request->view) {
            return view('pdf.consulta_externa.odonto.evaluacion', $data);
        }
        $pdf->loadHeaderView('pdf.common.snappy.header_landscape');
       // $pdf->loadView('pdf.consulta_externa.odonto.evaluacion', $data);
        $pdf->loadView('pdf.consulta_externa.odonto.evaluacion', $data,[],true);
        return $pdf->stream();
    }

    public function records(Request $request)
    {
        $raw = $this->getRecords();
        return EvaluacionResource::collection($raw->paginate());
    }

    private function getRecords()
    {
        $query = Evaluacion::query()->orderBy('fecha_ultimo_tratamiento', 'desc');

        return $query;
    }
}
