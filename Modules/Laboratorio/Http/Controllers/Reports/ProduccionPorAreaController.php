<?php

namespace Modules\Laboratorio\Http\Controllers\Reports;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\v1\Area;
use App\Models\Auditoria;

class ProduccionPorAreaController extends Controller
{


    public function produccionPorAreaExcel(Request $request)
    {
        setlocale(LC_ALL, 'es_ES');
        $idArea = $request->idArea;
        $dt = new Carbon($request->fecha . "-01");
        $day = $dt->day;
        $month = $dt->month;
        $year = $dt->year;
        $raw = DB::select("EXEC ProduccionLaboratorioPorIdAreaYFecha ?, ?", [$idArea,  "$year-$month-$day"]);
        if(count($raw) == 0) return response()->json(['message' => 'No hay datos para mostrar'], 404);
        $data = collect($raw);
        $area = Area::find($idArea);
        $nombreArea = $area->Nombre;
        Auditoria::Registrar(auth()->id(), 'AreasLaboratorio', 'Genero_Reporte_Produccion', $area->IdAreaLaboratorio, json_encode($request->all()));
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\ProduccionLaboratorioExport($data, $nombreArea, $dt), "PRODUCCIÓN-$nombreArea-$year-$month.xlsx");
    }
}
