<?php
namespace Modules\Reporte\Traits;

use App\Models\Servicio;
use App\SIGH\Models\Common\Parametro;
use Carbon\Carbon;
use Modules\Common\Models\Medico;
use Modules\Firma\Models\Doc;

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
        $this->deleteReporteHojaReferencia();
        $this->reporteHojaHis->Original = base64_encode($this->reporteHojaHisPdf(true));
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

        $this->with([
                'HisAtenciones' => function($query){
                    $query->with([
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
                }
        ]);

        
        $incuyeTriaje   = true;

        $params = Parametro::where('Tipo', 'DATOS_GENERALES')->get();

        $servicio = Servicio::find($this->IdServicio);

        $medico = Medico::find($this->IdMedico);

        $fecha = $this->Fecha->format('Y-m-d');
        
        $fechaInicio = Carbon::parse($fecha.' '.$this->HoraInicio);
        $fechaFin = Carbon::parse($fecha.' '.$this->HoraFin);

        $hisAtenciones = $this->HisAtenciones;
        $view = view('reporte::hoja-his.index', compact('hisAtenciones', 'params', 'servicio', 'medico', 'fechaInicio', 'fechaFin','incuyeTriaje'));
         

        $pdf = mpdfclass(['margin_top' => 5, 'margin_bottom' => 8], false);
        $pdf->loadFooterView('reporte::hoja-his.footer');
        $pdf->loadHTML($view);

        if(!$output) {
            return $pdf->stream("HIS.pdf");
        }else {
            return $pdf->output();
        }
    }
}
