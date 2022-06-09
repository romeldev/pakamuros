<?php

namespace App\Http\Controllers\HC;

use App\Exports\HC\MovExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\HC\MovResource;
use App\Models\HistoriaClinica\MovimientoHistoriaClinica;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function records(Request $request)
    {
        $records = $this->getRecords($request->all());

        return MovResource::collection($records->paginate($request->per_page));
    }
    public function filters(Request $request)
    {
    }
    public function donwload(Request $request,$type)
    {
        $resources = [];
        $resources['records'] = MovResource::collection($this->getRecords($request->all())->get())->toArray($request);

        return (new MovExport())->resources($resources)->download('Movimientos de Historia Clinica'. Carbon::now() . '.xlsx');
    }
    private function getRecords(array $request)
    {
        $nroHc = $request['nroHistoria'];
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        $query = MovimientoHistoriaClinica::orderByDesc('FechaMovimiento');
        if ($nroHc) {
            $query = $query->whereHas('paciente', function ($q) use ($nroHc) {
                $q->where('NroHistoriaClinica', $nroHc);
            });
        }
        $query = $query->whereRaw("FechaMovimiento BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        return $query;
    }
}
