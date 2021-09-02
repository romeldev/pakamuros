<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductionPerServiceController extends Controller
{
    public function filter(Request $request)
    {
        //dd('paso');
    }
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());
        return $this->paginate($records,$request->per_page);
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
        $values = DB::connection("sqlsrv")->select("EXEC lab_produccion_servicio_per_dates ?,?", [$d_start, $d_end]);
        return $values;
    }
    public function paginate($items, $perPage = 15, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}
