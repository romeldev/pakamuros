<?php

namespace App\Http\Controllers\Emergencia;

use App\Helpers\PeriodoHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Emer\AdmisionResource;
use App\Models\Atencion;
use Illuminate\Http\Request;

class AdmisionController extends Controller
{
    public function filter(Request $request)
    {
        return [];
    }
    public function records(Request $request)
    {
        $periodo = (new PeriodoHelper($request->all()))->getPeriod('Y-m-d');
        $dataQ = $this->getRecords($periodo, $request);
        return AdmisionResource::collection($dataQ->paginate($request->per_page));
    }
    private function getRecords($periodo, $request)
    {
        $data = Atencion::whereHas('tipoServicio', function ($query) {
            $query->whereIn('IdTipoServicio', [2, 4]);
        })->OrderBy('IdAtencion', 'desc');


        //$data = $data->whereBetween('FechaIngreso', [$periodo->start, $periodo->end]);

        if (isset($request->paciente_id)) {
            $data = $data->where('IdPaciente', $request->paciente_id);
        }


        return $data;
    }
}
