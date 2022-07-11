<?php

namespace Modules\Hospitalizacion\Http\Controllers;

use App\Helpers\PeriodoHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Emer\AdmisionResource;
use App\Models\Admision\TipoAlta;
use App\Models\Atencion;
use App\Models\TipoServicio;
use Illuminate\Http\Request;

class AdmisionController extends Controller
{
    public function filter(Request $request)
    {
        $data['tipos_servicio'] = TipoServicio::DisplaySelect();
        $data['tipos_alta'] = TipoAlta::DisplaySelect();
        return  $data;
    }
    public function records(Request $request)
    {
        $periodo = (new PeriodoHelper($request->all()))->getPeriod('Y-m-d H:i:s');
        $dataQ = $this->getRecords($periodo, $request);
        return AdmisionResource::collection($dataQ->paginate($request->per_page));
    }
    private function getRecords($periodo, $request)
    {
        /*$data = Atencion::whereHas('tipoServicio', function ($query) {
            $query->whereIn('IdTipoServicio', [2, 4]);
        })->OrderBy('IdAtencion', 'desc');*/
        //dd($periodo);

        $data = Atencion::with(['fuenteFinanciamiento_sgh', 'paciente'])
          //  ->leftJoin('FacturacionCuentasAtencion as FCA', 'Atenciones.IdAtencion', '=', 'FCA.IdCuentaAtencion')
            ->OrderBy('IdAtencion', 'desc');
        $data = $data->whereRaw("CONVERT(DATETIME, CONCAT( CONVERT(varchar, FechaIngreso, 23),' ',HoraIngreso ),102) BETWEEN {ts'$periodo->start'} AND {ts'$periodo->end'}");;
        //$data = $data->whereRaw("FCA.FechaCreacion BETWEEN {ts'$periodo->start'} AND {ts'$periodo->end'}");

        //$data = $data->where('IdTipoAlta', '!=',NULL);
        if (isset($request->paciente_id)) {
            $data = $data->where('IdPaciente', $request->paciente_id);
        }
        if (isset($request->tipo_servicio_id)) {
            $data = $data->where('IdTipoServicio', $request->tipo_servicio_id);
        }
        if (isset($request->tipo_alta_id)) {
            $data = $data->where('IdTipoAlta', $request->tipo_alta_id);
        }


        return $data;
    }
}
