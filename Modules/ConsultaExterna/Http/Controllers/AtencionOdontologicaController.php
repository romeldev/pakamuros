<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BancoSangre\Models\Especialista;
use Modules\ConsultaExterna\Http\Resources\Odonto\EvaluacionResource;
use Modules\ConsultaExterna\Models\Odonto\Condicion;
use Modules\ConsultaExterna\Models\Odonto\Evaluacion;

class AtencionOdontologicaController extends Controller
{
    public function filter(Request $request){
        $data = [];
        $data['especialistas'] = Especialista::DisplaySelect();
        $data['condiciones'] = Condicion::DisplaySelect();
        return response()->json($data);
    }

    public function records(Request $request){
        $raw = $this->getRecords();
        return EvaluacionResource::collection($raw->paginate());
    }

    private function getRecords(){
        $query = Evaluacion::query();

        return $query;
    }
}
