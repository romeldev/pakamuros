<?php

namespace Modules\ConsultaExterna\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\BancoSangre\Models\Especialista;
use Modules\ConsultaExterna\Http\Resources\Odonto\EvaluacionResource;
use Modules\ConsultaExterna\Models\Odonto\Evaluacion;
use Modules\ConsultaExterna\Models\Odonto\TipoTratamiento;

class AtencionOdontologicaController extends Controller
{
    public function filter(Request $request){
        $data = [];
        //$data['etapas_vida'] = EtapaVida::DisplaySelect();
        $data['especialistas'] = Especialista::DisplaySelect();
        $data['tipos_tratamientos'] = TipoTratamiento::DisplaySelect();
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
