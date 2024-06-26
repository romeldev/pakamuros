<?php

namespace Modules\Hospitalizacion\Http\Controllers\Reportes;
 
use Carbon\Carbon;

use App\Models\Atencion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmergenciaHospiExport;
use App\Exports\HospiEmergenciaExport;

class ReporteHospiEmergenciaController extends Controller
{
    public function exportarexcel(Request $request)
    {
        $year = (int) $request->anio;  // Cast a entero
        $month = (int) $request->mes;  // Cast a entero
 
 
        // $dt = new Carbon($request->fecha . "-01");
        // $day = $dt->day;
        // $month = $dt->month;
        // $year = $dt->year;
        setlocale(LC_ALL, 'es_ES');
 
        $raw = DB::connection('sigh')->table('REPORTEEMERGENCIAS3')
        ->whereRaw("YEAR(CONVERT(DATE, FECEGR, 103)) = ?", [$year])
        ->whereRaw("MONTH(CONVERT(DATE, FECEGR, 103)) = ?", [$month])
        ->get();
        $data = collect($raw);
   

        return Excel::download(new HospiEmergenciaExport($data), "PRODUCCIÓN-{$year}-{$month}.xlsx");

    }
    // public function exportarexcel(Request $request)
    // {
    //     $year = (int) $request->periodo;  // Cast a entero
    //     $month = (int) $request->periodo;  // Cast a entero
 
 
    //     // $dt = new Carbon($request->fecha . "-01");
    //     // $day = $dt->day;
    //     // $month = $dt->month;
    //     // $year = $dt->year;
    //     setlocale(LC_ALL, 'es_ES');
 
    //     $raw = DB::connection('sigh')->table('REPORTEEMERGENCIAS3')
    //     ->whereRaw("YEAR(CONVERT(DATE, FECEGR, 103)) = ?", [$year])
    //     ->whereRaw("YEAR(CONVERT(DATE, FECEGR, 103)) = ?", [$month])
      
    //     ->get();
    //     $data = collect($raw);
   

    //     return Excel::download(new HospiEmergenciaExport($data), "PRODUCCIÓN-{$year}-{$month}.xlsx");

    // }
}
