<?php

namespace Modules\Enfermeria\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;


use Barryvdh\Snappy\Facades\SnappyPdf;


class EnfermeriaController extends Controller
{
    public function graficaSv(Request $request)
    {
        $view = view('enfermeria::reports.grafica-sv.index');


        if($request->format=='html') return $view;

        $pdf = SnappyPdf::loadHTML($view->render());
        $pdf->setOption('page-size', 'A4');
        $pdf->setOption('margin-top', '8mm');
        $pdf->setOption('margin-left', '8mm');
        $pdf->setOption('margin-right', '8mm');
        $pdf->setOption('margin-bottom', '0mm');
        $pdf->setOption('footer-html', '<div></div>');
        $pdf->setOption('footer-line', false);
        return $pdf->inline();

        // $pdf = \App::make('snappy.pdf.wrapper');
        // $pdf->setOption('page-size', 'A4');
        // $pdf->setOption('margin-top', '8mm');
        // $pdf->setOption('margin-left', '8mm');
        // $pdf->setOption('margin-right', '8mm');
        // $pdf->setOption('margin-bottom', '8mm');
        // $pdf->setOption('footer-html', '<div></div>');
        // $pdf->setOption('footer-line', false);
        // $pdf->setOption('print-media-type', true);
        // // $pdf->setOption('zoom', '1.3');
        // $pdf->loadHTML($view);
        // return $pdf->inline();
    }
}
