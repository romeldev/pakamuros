<?php

namespace App\Http\Controllers\HC;

use App\Exports\HC\MovExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\HC\MovResource;
use App\Models\HistoriaClinica\MovimientoHistoriaClinica;
use App\User;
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
        $meta = [];
        $meta['empleados'] = User::CanBarItem('MovimientoHistoria')
            ->get()->transform(function ($item) {
                return [
                    'text' => $item->FullName,
                    'value' => $item->IdEmpleado,
                ];
            });
        return response()->json($meta);
    }
    public function donwload(Request $request, $type)
    {
        $resources = [];
        $resources['records'] = MovResource::collection($this->getRecords($request->all())->get())->toArray($request);

        return (new MovExport())->resources($resources)->download('Movimientos de Historia Clinica' . Carbon::now() . '.xlsx');
    }
    private function getRecords(array $request)
    {
        ini_set('memory_limit', '-1');
        $nroHc = explode(",", $request['nroHistoria']);
        $empleadosId = json_decode($request['empleadosId']);;
        $periodo = perdiodohelper($request)->getPeriod('Y-m-d H:i:s');
        $date_ini = $periodo->start;
        $date_end = $periodo->end;
        $query = MovimientoHistoriaClinica::orderByDesc('FechaMovimiento');
        if ($request['nroHistoria']) {
            $query = $query->whereHas('paciente', function ($q) use ($nroHc) {
                $q->whereIn('NroHistoriaClinica', $nroHc);
            });
        }
        if ($request['empleadosId']) {
            $query = $query->whereIn('IdEmpleadoArchivo', $empleadosId);
        }

        if ($request['todos'] != 'true') {
            $query = $query->whereRaw("FechaMovimiento BETWEEN {ts'$date_ini'} AND {ts'$date_end'}");
        }
        return $query;
    }
}
