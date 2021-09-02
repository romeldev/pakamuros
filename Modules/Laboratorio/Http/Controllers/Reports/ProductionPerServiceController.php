<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use App\Models\Examen;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductionPerServiceController extends Controller
{
    public function filter(Request $request)
    {
        //dd('paso');
    }
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        $values = $records->paginate($request->per_page);
        return $values;
    }
    public function getRecords($request)
    {
        $period      = $request['period'];
        $month_start = $request['month_start'];
        $month_end   = $request['month_end'];
        $date_start  = $request['date_start'];
        $date_end    = $request['date_end'];
        $d_start     = null;
        $d_end       = null;

        switch ($period) {
            case 'month':
                $d_start = Carbon::parse($month_start . '-01')->format('Y-m-d');
                $d_end   = Carbon::parse($month_start . '-01')->endOfMonth()->format('Y-m-d');
                break;
            case 'between_months':
                $d_start = Carbon::parse($month_start . '-01')->format('Y-m-d');
                $d_end   = Carbon::parse($month_end . '-01')->endOfMonth()->format('Y-m-d');
                break;
            case 'date':
                $d_start = $date_start;
                $d_end   = $date_start;
                break;
            case 'between_dates':
                $d_start = $date_start;
                $d_end   = $date_end;
                break;
        }

        $model = Examen::whereNull('Examenes.examen_id');
        $model = $model->selectRaw("ts.Descripcion AS tipo_servicio, s.Nombre AS servicio, Examenes.Descripcion AS examen, COUNT(Examenes.Descripcion) AS cant");
        $model = $model->join('OrdenesLaboratorio AS ol', 'ol.IdOrdenLaboratorio', '=', 'Examenes.IdOrdenLaboratorio');
        $model = $model->join(DB::Raw('SIGH.dbo.Servicios AS s'), 'ol.IdServicio', '=', DB::Raw('s.IdServicio'));
        $model = $model->join(DB::Raw('SIGH.dbo.TiposServicio AS ts'), DB::Raw('s.IdTipoServicio'), '=', DB::Raw('ts.IdTipoServicio'));
        $model = $model->whereBetween(DB::Raw('CONVERT(date, ol.FechaCreacion)'), [$d_start, $d_end]);
        $model = $model->where('ol.Estado', '!=', "'Ingresado'")->whereNull('Examenes.examen_id');
        $model = $model->orderByRaw('ts.Descripcion','s.Nombre', 'Examenes.Descripcion');
        $model = $model->groupByRaw('ts.Descripcion, s.Nombre, Examenes.Descripcion');
        return $model;
    }
}
