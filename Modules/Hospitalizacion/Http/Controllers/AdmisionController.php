<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Helpers\PeriodoHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Emer\AdmisionResource;
use App\Models\Atencion;
use App\Models\TipoServicio;
use Illuminate\Http\Request;

class AdmisionController extends Controller
{
    public function filter(Request $request)
    {
        $data['tipos_servicio'] = TipoServicio::get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoServicio,
                'text' => $item->Descripcion
            ];
        });
        return  $data;
    }
    public function records(Request $request)
    {
        $periodo = (new PeriodoHelper($request->all()))->getPeriod('d-m-Y');
        $dataQ = $this->getRecords($periodo, $request);
        return AdmisionResource::collection($dataQ->paginate($request->per_page));
    }
    private function getRecords($periodo, $request)
    {
        /*$data = Atencion::whereHas('tipoServicio', function ($query) {
            $query->whereIn('IdTipoServicio', [2, 4]);
        })->OrderBy('IdAtencion', 'desc');*/

        $data = Atencion::OrderBy('IdAtencion', 'desc');
        $data = $data->whereBetween('FechaIngreso', [$periodo->start, $periodo->end]);

        if (isset($request->paciente_id)) {
            $data = $data->where('IdPaciente', $request->paciente_id);
        }
        if (isset($request->tipo_servicio_id)) {
            $data = $data->where('IdTipoServicio', $request->tipo_servicio_id);
        }


        return $data;
    }
}
