<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Exports\FarmaciaConsumoMensualizadoExport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReporteConsumoMensualizadoFarmaciaController extends Controller
{

    public function components()
    {
        $response = ["months" => [], "years" => []];
        $response["months"] = [
            ["id" => 1, "text" => "1 Enero"],
            ["id" => 2, "text" => "2 Febrero"],
            ["id" => 3, "text" => "3 Marzo"],
            ["id" => 4, "text" => "4 Abril"],
            ["id" => 5, "text" => "5 Mayo"],
            ["id" => 6, "text" => "6 Junio"],
            ["id" => 7, "text" => "7 Julio"],
            ["id" => 8, "text" => "8 Agosto"],
            ["id" => 9, "text" => "9 Septiembre"],
            ["id" => 10, "text" => "10 Octubre"],
            ["id" => 11, "text" => "11 Noviembre"],
            ["id" => 12, "text" => "12 Diciembre"],
        ];

        for($i = date('Y'); $i>=2021; $i--) {
            $response["years"][] = ["id" => $i, "text" => $i];
        }

        return $response;
    }

    public function download(int $month, int $year)
    {
        $results = collect(DB::connection("sqlsrv_sigh")
            ->select("exec HGJ_SP_REPORTE_CONSUMO_TOTAL_FARMACIA ?, ?", [$month, $year]));
        $period = str_pad($month, 2, '0', STR_PAD_LEFT).'-'.$year;

        if(count($results) > 0) {
            return Excel::download(new FarmaciaConsumoMensualizadoExport($results, $period), "CONSUMO-MENSUALZIADO-$period.xlsx");
        }
    }
}
