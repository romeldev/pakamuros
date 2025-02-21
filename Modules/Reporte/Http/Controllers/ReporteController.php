<?php

namespace Modules\Reporte\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaFarm;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Refcon\Models\Contrareferencia;
use Modules\Reporte\Models\CatpreGenerator;

use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\Hospitalizacion\Entities\HospSolicitud;

class ReporteController extends Controller
{
    public function catpre(Request $request)
    {
        $path = CatpreGenerator::generate($request->PeriodoCalculo, $request->FechaReporte);

        return response()->download($path)->deleteFileAfterSend(false);
    }

    public function recetaMedicamentos(RecetaFarm $receta)
    {
        return $receta->reporteRecetaMedicamentosPdf();
    }

    public function recetaIndicaciones(RecetaFarm $receta)
    {
        return $receta->reporteRecetaIndicacionesPdf();
    }

    public function formatoCe(Atencion $atencion)
    {
        return $atencion->reporteHistoriaCePdf();
    }

    public function hojaContrareferencia(Contrareferencia $contrareferencia)
    {
        return $contrareferencia->reporteHojaContrareferenciaPdf();
    }
    
    public function solicitudSop(SOPSolicitud $solicitud)
    {
        return $solicitud->reporteSolicitudSopPdf();
    }

    public function solicitudHosp(HospSolicitud $solicitud)
    {
        return $solicitud->reporteSolicitudHospPdf();
    }
}
