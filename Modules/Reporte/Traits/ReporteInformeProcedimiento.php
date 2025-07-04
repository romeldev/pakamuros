<?php
namespace Modules\Reporte\Traits;

use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Firma\Models\Doc;

trait ReporteInformeProcedimiento
{
    public function reporteInformeProcedimiento()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdOrden')
            ->where('TipoReporte', Doc::INFORME_PROCEDIMIENTO)
            ->withDefault(['TipoReporte' => Doc::INFORME_PROCEDIMIENTO]);
    }

    public function saveInformeProcedimiento()
    {
        $this->deleteInformeProcedimiento();
        $this->reporteInformeProcedimiento->Original = base64_encode($this->reporteInformeProcedimientoPdf(true));
        $this->reporteInformeProcedimiento->save();
    }

    public function deleteInformeProcedimiento()
    {
        if($this->reporteInformeProcedimiento->IdDoc) {
            $this->reporteInformeProcedimiento->delete();
            $this->load('reporteInformeProcedimiento');
        }
    }

    public function reporteInformeProcedimientoPdf($output = false)
    {
        if($this->reporteInformeProcedimiento->IdDoc) {
            return $this->reporteInformeProcedimiento->inline();
        }

        $orden = $this;
        /*$orden->AtencionProcedimiento->load([

            'DiagnosticosIngresoImg',
            'DiagnosticosIngresoImg.Diagnostico',
            'DiagnosticosIngresoImg.SubClasificacionDx',
            'DiagnosticosIngresoImg.OrdenDx',

            'DiagnosticosEgresoImg',
            'DiagnosticosEgresoImg.Diagnostico',
            'DiagnosticosEgresoImg.SubClasificacionDx',
            'DiagnosticosEgresoImg.OrdenDx',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',
            'AtencionSolicitud',
            'AtencionProcedimientoDatosAdicionales',

            'SolicitudesAnato',
            'SolicitudesAnato.DetallesBiospia'
        ]);*/

        $relaciones = [

            'DiagnosticosIngresoProc',
            'DiagnosticosIngresoProc.Diagnostico',
            'DiagnosticosIngresoProc.SubClasificacionDx',

            'DiagnosticosEgresoProc',
            'DiagnosticosEgresoProc.Diagnostico',
            'DiagnosticosEgresoProc.SubClasificacionDx',

            'Procedimientos.Producto',
            'Procedimientos.Diagnostico',

            'RecetasFarm',
            'RecetasFarm.Estado',
            'RecetasFarm.PuntoCarga',
            'RecetasFarm.Detalles.Item',

        ];

        if ($orden->IdTipoServicio == TipoServicio::CONSULTA_EXTERNA) {
            $orden->AtencionProcedimiento->load($relaciones);
        } else {
            $orden->load($relaciones);
            
        }

        $pdf = \App::make('snappy.pdf.wrapper');

        $html = view('reporte::informe-procedimiento.index', compact('orden'))->render();
        $htmlHeader = view('reporte::informe-procedimiento.header')->render();
        // $htmlFooter = view('reporte::historia-ce.footer', compact('atencion'))->render();

        if(request()->format=='html') return $html;
        if(request()->format=='html-header') return $htmlHeader;
        // if(request()->format=='html-footer') return $htmlFooter;

        $htmlHeader && $pdf->setOption('header-html', $htmlHeader);
        // $htmlFooter && $pdf->setOption('footer-html', $htmlFooter);

        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('header-line', true);
        $pdf->setOption('footer-line', true);
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('footer-left', '');
        $pdf->loadHTML($html);

        if(!$output) {
            return $pdf->inline("INFORME - PROCEDIMIENTO.pdf");
        }else {
            return $pdf->output();
        }
    }
}
