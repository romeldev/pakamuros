<?php

namespace Modules\CentroQuirurgico\Traits;

use Dompdf\Options;
use Illuminate\Support\Str;
use Ramsey\Uuid\Uuid;

trait Reportable
{
    // output: html, inline, download, content, b64
    public function generate($config=[])
    {
        $title = $config['title'] ?? null;
        $title = $this->getReportTitle($title);
        $view = $this->getReportView($title);

        $output = $config['output'] ?? 'inline';

        $options = $config['options'] ?? [];

        if($output=='html') return $view;

        $pdf = \App::make('snappy.pdf.wrapper');
        $pdf->setOption('margin-top', '30mm');
        $pdf->setOption('margin-left', '10mm');
        $pdf->setOption('margin-right', '10mm');
        $pdf->setOption('margin-bottom', '20mm');
        $pdf->setOption('footer-left', config('app.name'));
        $pdf->setOption('header-html', view('common::reports.partials.header')->render());


        foreach($options as $key => $value) {
            $pdf->setOption($key, $value);
        }

        $pdf->loadHTML($view);

        if($output=='download') {
            return $pdf->download($title.".pdf");
        }

        if($output=='inline') {
            return $pdf->inline($title.".pdf");
        }

        if($output=='content') {
            return $pdf->output();
        }

        if($output=='b64') {
            return base64_encode($pdf->output());
        }
    }

    public function getReportTitle($title=null)
    {
        if($title) return $title;

        $id = $this->attributes[$this->primaryKey];

        $title = preg_replace('/(?<!\ )[A-Z]/', ' $0', $this->getClassName());
        $title = ltrim($title);
        $title = $title.' '.$id;

        return $title;
    }

    public function getReportView($title='Reporte')
    {
        if(!$this->reportView){
            throw new \Exception('No se ha definido la vista para el reporte');
        }

        $className = lcfirst($this->getClassName());
        return view($this->reportView, [$className => $this, 'title' => $title]);
    }

    public function getClassName()
    {
        return class_basename($this);
    }
}
