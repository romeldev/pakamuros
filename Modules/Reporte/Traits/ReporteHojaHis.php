<?php
namespace Modules\Reporte\Traits;

use App\Models\Servicio;
use App\SIGH\Models\Common\Parametro;
use Carbon\Carbon;
use Modules\Common\Models\Medico;
use Modules\Firma\Models\Doc;
use Modules\His\Models\HisAtencion;

trait ReporteHojaHis
{
    public function reporteHojaHis()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdProgramacion')
            ->where('TipoReporte', Doc::HOJA_HIS)
            ->withDefault(['TipoReporte' => Doc::HOJA_HIS]);
    }

    public function saveReporteHojaHis()
    {
        $this->deleteReporteHojaHis();
        $this->reporteHojaHis->Original = base64_encode($this->reporteHojaHisPdf());
        $this->reporteHojaHis->save();
    }

    public function deleteReporteHojaReferencia()
    {
        if($this->reporteHojaHis->IdDoc) {
            $this->reporteHojaHis->delete();
            $this->load('reporteHojaHis');
        }
    }

    public function reporteHojaHisPdf($output = false)
    {
        if($this->reporteHojaHis->IdDoc) {
            return $this->reporteHojaHis->inline();
        }

        $programacion = $this;

        
        $incuyeTriaje   = true; //$request->Triaje == 'true' ? true : false;

        $fecha = $programacion->Fecha->format('Y-m-d');
        $fechaInicio = Carbon::parse($fecha.' '.$programacion->HoraInicio);
        $fechaFin = Carbon::parse($fecha.' '.$programacion->HoraFinProgramacion);

        $params = Parametro::where('Tipo', 'DATOS_GENERALES')->get();

        $servicio = Servicio::find($programacion->IdServicio);

        $medico = Medico::find($programacion->IdMedico);

        $query = HisAtencion::where('IdServicio', $programacion->IdServicio)
            ->where('IdMedico', $programacion->IdMedico)
            ->whereRaw("CONCAT(CONVERT(VARCHAR, FechaIngreso, 23), ' ', HoraIngreso) BETWEEN ? And ?", [$fechaInicio->format('Y-m-d H:i'), $fechaFin->format('Y-m-d H:i')])
            ->with([
                'DistritoProcedencia.Provincia.Departamento',
                'Etnia',
                //'Fiananciador',
                'Diagnosticos',
                'Procedimientos',
                'Diagnosticos.HisLab',
                'Diagnosticos.HisLab2',
                'Diagnosticos.HisLab3',
                'Procedimientos.HisLab',
                'Procedimientos.HisLab2',
                'Procedimientos.HisLab3'
            ])
            ->orderBy('FechaIngreso');

        $hisAtenciones = $query->get();
        $view = view('his::reports.his.index', compact('hisAtenciones', 'params', 'servicio', 'medico', 'fechaInicio', 'fechaFin','incuyeTriaje'));
         

        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 5], false);
        $pdf->loadHTML($view);

        if(!$output) {
            return $pdf->stream("HIS.pdf");
        }else {
            return $pdf->output();
        }
    }
}
