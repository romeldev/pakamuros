<?php

namespace Modules\ConsultaExterna\Http\Controllers\Odonto;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\BancoSangre\Models\Especialista;
use Modules\ConsultaExterna\Http\Resources\Odonto\EvaluacionCRUDResource;
use Modules\ConsultaExterna\Http\Resources\Odonto\EvaluacionResource;
use Modules\ConsultaExterna\Models\Odonto\Condicion;
use Modules\ConsultaExterna\Models\Odonto\CondicionDiente;
use Modules\ConsultaExterna\Models\Odonto\Evaluacion;
use Modules\ConsultaExterna\Models\Odonto\IndHigOralSimp;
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

    public function crudResource(Evaluacion $evaluacion)
    {
        return new EvaluacionCRUDResource($evaluacion);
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

    public function print(Evaluacion $evaluacion, Request $request)
    {
        $odonto = Odontograma::first();
        $data['odontograma'] =  $odonto->original_dientes;
        $data['evaluacion'] = ((new EvaluacionCRUDResource($evaluacion))->response()->getData(true))['data'];
        //dd($data['evaluacion']['dientesIniciales']);
        //dd($data['evaluacion']);
        $pdf = snappy([
            "title" => "FICHA EVALUCIÓN ODONTOLÓGICA",
            "page-size" => "Legal",
            "margin-top" => "25mm",
            "margin-bottom" => "0mm",
            "margin-right" => "4mm",
            "margin-left" => "4mm",
        ]);
        //$pdf->loadHeaderView('pdf.common.header_landscape');
        if ($request->view) {
            return view('pdf.consulta_externa.odonto.demo', $data);
        }
        $pdf->loadHeaderView('pdf.common.snappy.header_landscape');
        $pdf->loadView('pdf.consulta_externa.odonto.demo', $data);
        return $pdf->stream();
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $riesgoCariesIniRaw = $request->riesgo_caries_ini;
            $riesgoCariesFinRaw = $request->riesgo_caries_fin;
            $riesgoCariesIni = RiesgoCaries::storeOrUpdate($riesgoCariesIniRaw);
            $riesgoCariesFin = RiesgoCaries::storeOrUpdate($riesgoCariesFinRaw);
            $evaluacion = Evaluacion::create($request->all());
            $evaluacion->riesgo_caries_ini_id = $riesgoCariesIni->id;
            $evaluacion->riesgo_caries_fin_id = $riesgoCariesFin->id;
            $evaluacion->save();
            $dientesIni = $request->dientesIniciales;
            $this->storeCondicionesDientes($dientesIni, $evaluacion->id);
            DB::commit();
            return new EvaluacionResource($evaluacion);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function update(Evaluacion $evaluacion, Request $request)
    {
        DB::beginTransaction();
        try {
            $riesgoCariesRaw = $request->riesgo_caries_fin;
            $riesgoCaries = RiesgoCaries::storeOrUpdate($riesgoCariesRaw);
            $evaluacion->riesgo_caries_fin_id = $riesgoCaries->id;
            $evaluacion->save();
            $dientesIni = $request->dientesActuales;
            $this->storeCondicionesDientes($dientesIni, $evaluacion->id,666);
            DB::commit();
            return new EvaluacionResource($evaluacion);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    private function storeCondicionesDientes($dientes, $evaluacionId, $tratamientoId = null)
    {
        foreach ($dientes as $key => $diente) {
            foreach ($diente['condicionesExport'] as $key => $condicion) {
                $condicion = needle($condicion);
                CondicionDiente::create([
                    'evaluacion_id' => $evaluacionId,
                    'tratamiento_id' => $tratamientoId,
                    'diente_id' => $diente['id'],
                    'seccion_id' => $condicion->seccion_id,
                    'condicion_id' => $condicion->condicion_id,
                    'estado' => $condicion->estado
                ]);
            }
        }
    }
}
