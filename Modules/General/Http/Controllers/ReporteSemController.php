<?php

namespace Modules\General\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Exports\SemEmergenciaExport;
use Maatwebsite\Excel\Facades\Excel;
use App\SIGH\Models\Common\Diagnostico;
use App\Exports\SemHospitalizacionExport;
use Modules\General\Http\Requests\DiagnosticoRequest;
use Modules\General\Http\Resources\DiagnosticoResource;
use Modules\General\Http\Resources\DiagnosticoShowResource;

class ReporteSemController extends Controller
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
        $raw = DB::connection('sigh')->table('ReporteSemEmergenciaView')
            // ->whereRaw("YEAR(CONVERT(DATE, FECEGR, 103)) = ?", [$year])
            // ->whereRaw("MONTH(CONVERT(DATE, FECEGR, 103)) = ?", [$month])
            ->whereRaw("YEAR(CONVERT(DATE, FECEGR, 101)) = ?", [$year])
            ->whereRaw("MONTH(CONVERT(DATE, FECEGR, 101)) = ?", [$month])
            ->get();
        $data = collect($raw);
        return Excel::download(new SemEmergenciaExport($data), "PRODUCCIÓN-{$year}-{$month}.xlsx");
    }
    public function exportarexcelHosp(Request $request)
    {
        $year = (int) $request->anio;  // Cast a entero
        $month = (int) $request->mes;  // Cast a entero
        // $dt = new Carbon($request->fecha . "-01");
        // $day = $dt->day;
        // $month = $dt->month;
        // $year = $dt->year;
        setlocale(LC_ALL, 'es_ES');

        $raw = DB::connection('sigh')->table('ReporteSemHospitalizacionView')
            ->whereRaw("YEAR(CONVERT(DATE, FECEGR, 101)) = ?", [$year])
            ->whereRaw("MONTH(CONVERT(DATE, FECEGR, 101)) = ?", [$month])
            ->get();
        $data = collect($raw);
        return Excel::download(new SemHospitalizacionExport($data), "PRODUCCIÓN-{$year}-{$month}.xlsx");
    }
}
