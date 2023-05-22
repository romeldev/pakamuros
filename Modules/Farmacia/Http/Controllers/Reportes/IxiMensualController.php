<?php

namespace Modules\Farmacia\Http\Controllers\Reportes;

use App\Classes\JasperHelper;
use App\Classes\MPDFClass;
use App\Exports\IciMensualExport;
use App\Http\Controllers\Controller;

use App\Models\Atencion;
use App\Models\Farmacia\FarmAlmacen;
use App\Models\Farmacia\IciMensual;
use App\Models\Farmacia\IciMensualCabecera;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PHPJasper\PHPJasper;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IxiMensualController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(["componentes", "buscarPorPeriodo", "getIndicadores", "autorizar"]);
    }

    public function componentes(): array
    {
        $respuesta = array();
        $respuesta["periodos"] = $this->getPeriodos();
        return $respuesta;
    }

    public function buscarPorPeriodo(string $periodo)
    {
        $registros = IciMensualCabecera::where('annomes', $periodo)->orderBy("codigo_pre")->get();
        return $registros;
    }

    private function getPeriodos()
    {
        $periodos = IciMensual::select(DB::raw("distinct annomes as value,
        (select top 1 UPPER(Descripcion) from HIS_Meses
        where IdMes = CAST(RIGHT(annomes, 2) as int)) collate Modern_Spanish_CI_AS+' '+LEFT(annomes, 4) as text"))
            ->orderBy("annomes", "desc")->get();
        return $periodos;
    }

    public function getIndicadores(string $periodo, string $codigo, string $tipsum)
    {
        $fechaInicial = Carbon::createFromDate(substr($periodo, 0, 4), substr($periodo, -2))->firstOfMonth();
        $fechaFinal = Carbon::createFromDate(substr($periodo, 0, 4), substr($periodo, -2))->lastOfMonth();

        $records = IciMensual::where('annomes', $periodo)->where('codigo_pre', $codigo)->where('tipsum', $tipsum)->get();
        $numInconsistencias = $records->sum('inconsistencia');
        $numInconsistenciasCorregidas = $records->sum('corregido');
        $numVencidosMesSismed = $records->where('fec_exp', '>=', $fechaInicial)->where('fec_exp', '<=', $fechaFinal)->count();
        $numVencidosMesDonacion = $records->where('do_fecexp', '>=', $fechaInicial)->where('fec_exp', '<=', $fechaFinal)->count();

        return [
            ["clave" => "Periodo", "valor" => $periodo],
            ["clave" => "Código", "valor" => $codigo],
            ["clave" => "Tipo de suministro", "valor" => $tipsum],
            ["clave" => "Inconsistencias", "valor" => $numInconsistencias],
            ["clave" => "Inconsistencias corregidas y otros (ejemplo: fechas)", "valor" => $numInconsistenciasCorregidas],
            ["clave" => "Vencidos en el mes (SISMED)", "valor" => $numVencidosMesSismed],
            ["clave" => "Vencidos en el mes (DONACIÓN)", "valor" => $numVencidosMesDonacion]
        ];
    }

    public function autorizar(string $periodo, string $codigo, string $tipsum)
    {
        try {
            $cabecera = IciMensualCabecera::where('annomes', $periodo)->where('codigo_pre', $codigo)->where('tipsum', $tipsum)->first();
            $cabecera->usuario_autoriza = Auth::id();
            $cabecera->fecha_autoriza = Carbon::now();
            $cabecera->estado = true;
            $cabecera->save();
            return ["status" => 200, "mensaje" => "Autorización realizada"];
        } catch (\Exception $e) {
            return ["status" => 500, "mensaje" => "No se pudo realizar la autorización, error: {$e->getMessage()}"];
        }
    }

    public function excel_all(string $periodo)
    {
        $detalles = IciMensual::with('item')->where('annomes', $periodo)->get();
        return Excel::download(new IciMensualExport($detalles, $periodo), "MENSUAL-$periodo.xlsx");
    }

    public function excel(string $periodo, string $codigo, string $tipsum)
    {
        $detalles = IciMensual::where('annomes', $periodo)
            ->where("codigo_pre", $codigo)
            ->where("tipsum", $tipsum)
            ->get();

        return Excel::download(new IciMensualExport($detalles, $periodo), "MENSUAL-$periodo-$codigo-$tipsum.xlsx");
    }

    public function pdf(string $periodo, string $codigo, string $tipsum)
    {
        $tipoAlmacen = FarmAlmacen::select("idTipoLocales")->where('codigoSISMED', $codigo)->first()->idTipoLocales;
        $nombrePlantilla = "";

        switch ($tipoAlmacen) {
            case 'A':
                $nombrePlantilla = ($tipsum == "S") ? "reporte_idi_mensual" : "reporte_idi_mensual_donacion";
                break;
            case 'F':
                $nombrePlantilla = ($tipsum == "S") ? "reporte_ici_mensual" : "reporte_ici_mensual_donacion";
                break;
        }

        $jasperObject = new JasperHelper();

        try {
            $parametros = [
                "annomes" => $periodo,
                "codigo_pre" => $codigo,
                "logo_minsa" => resource_path() . "/jasper/templates/minsa.jpg",
                "logo_sismed" => resource_path() . "/jasper/templates/sismed.png",
            ];
            $archivoGenerado = $jasperObject->generatePdfWithDB($nombrePlantilla, $parametros);
            $prettyNameFile = "$nombrePlantilla " . date("d.m.Y H_i_s") . ".pdf";
            return response()->file($archivoGenerado, ['Content-Disposition' => 'inline; filename="' . $prettyNameFile . '"'])->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            throw new \Exception("Ha ocurrido un error: " . $jasperObject->output());
        }
    }
}
