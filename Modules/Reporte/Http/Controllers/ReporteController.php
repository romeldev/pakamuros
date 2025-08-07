<?php

namespace Modules\Reporte\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\RecetaFarm;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\AnatoPatologia\Models\Informes;
use Modules\AnatoPatologia\Models\Solicitudes;
use Modules\Refcon\Models\Contrareferencia;
use Modules\Reporte\Models\CatpreGenerator;

use Modules\CentroQuirurgico\Models\SOPSolicitud;
use Modules\Hospitalizacion\Entities\HospSolicitud;
use Modules\Imagenologia\Models\AtencionImagenologia;
use Modules\Procedimiento\Models\Orden;
use Modules\Programacion\Models\ProgramacionMedica;
use Modules\Refcon\Models\Referencia;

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


    public function solicitudAnato(Solicitudes $solicitude)
    {
        return $solicitude->reporteSolicitudAnatoPdf();
    }
    public function informesAnato(Informes $informe)
    {
        return $informe->reporteInformeAnatoPdf();
    }

    public function hojaReferencia(Referencia $referencia)
    {
        return $referencia->reporteHojaReferenciaPdf();
    }

    public function reporteTopico(Atencion $atencion)
    {
        return $atencion->reporteTopicoPdf();
    }

<<<<<<< HEAD
    public function informeProcedimiento(Orden $orden)
    {
        return $orden->reporteInformeProcedimientoPdf();
    }

=======
    public function hojaHis(ProgramacionMedica $programacion)
    {
        return $programacion->reporteHojaHisPdf();
    }
>>>>>>> edbd52bcc6062514c5fbb2783b40a65e64cf7d40
}
