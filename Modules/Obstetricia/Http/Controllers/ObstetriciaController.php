<?php

namespace Modules\Obstetricia\Http\Controllers;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Maestra\TipoServicio;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;


use Barryvdh\Snappy\Facades\SnappyPdf;
use Modules\Obstetricia\Models\HojaGrafica;

class ObstetriciaController extends Controller
{
    public function graficaSv(Request $request)
    {
        $tipoServicio = TipoServicio::find(TipoServicio::EMERGENCIA);

        //$ups = 'EMERGENCIA';

        $hojaGrafica = HojaGrafica::find($request->IdAtencion);

        $atencion = Atencion::find($request->IdAtencion);
        $estancia = Estancia::find($request->IdEstancia); // agregado

        // $hojas = $hojaGrafica->calDatos();
        $hojas = $hojaGrafica->calDatosPorHoja($request->IdEstancia);

        $views = [];
        // Renderizar cada hoja en una vista separada
        foreach ($hojas as $nroHoja => $datosPorHoja)
        {
            $datasets = HojaGrafica::buildDatasets($datosPorHoja['SignosVitales'], $nroHoja, $datosPorHoja['FechaInicio']);

            $views[] = view('obstetricia::reports.grafica-sv.index', [
                'datos' => $datosPorHoja,
                'datasets' => $datasets,
                'atencion' => $atencion,
                'estancia' => $estancia,
                //'ups' => $ups,
            ])->render();
        }

        if ($request->format == 'html') {
            return implode('<div style="page-break-after: always;"></div>', $views);
        }

        if($request->format=='html') return $view;

        $pdf = SnappyPdf::loadHTML(implode('<div style="page-break-after: always;"></div>', $views));
        $pdf->setOption('page-size', 'A4');
        $pdf->setOption('margin-top', '8mm');
        $pdf->setOption('margin-left', '8mm');
        $pdf->setOption('margin-right', '8mm');
        $pdf->setOption('margin-bottom', '0mm');
        $pdf->setOption('footer-html', '<div></div>');
        $pdf->setOption('footer-line', false);
        return $pdf->inline();
    }
}
