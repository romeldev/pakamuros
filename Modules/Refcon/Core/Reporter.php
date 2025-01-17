<?php

namespace Modules\Refcon\Services;

class Reporter
{
    private $content;

    private $variables = [];

    private $values = [];

    private $pdf;

    function __construct()
    {
        $this->pdf = \App::make('snappy.pdf.wrapper');
    }

    public function getVariables()
    {
        return $this->variables;
    }

    public function loadHtml($html)
    {
        $this->loadContent($html);
    }

    public function loadPath($path)
    {
        $html = file_get_contents($path);
        $this->loadHtml($html);
    }

    public function loadContent($content)
    {
        $this->content = $content;
        $this->extractVariables();
    }

    public function extractVariables()
    {
        preg_match_all('/#_(\w+)/', $this->content, $matches);
        $this->variables = $matches[1];
    }

    public function setValues($values=[])
    {
        foreach ($values as $name => $value) {
            $this->setValue($name, $value);
        }
    }

    public function setValue($name, $value)
    {
        if (!in_array($name, $this->variables)) {
            throw new \Exception('La variable '.$name.' no existe en el template');
        }
        $this->values[$name] = $value;
    }

    public function setOptions($options=[])
    {
        foreach ($options as $key => $value) {
            $this->setOption($key, $value);
        }
    }

    public function setOption($key, $value)
    {
        $this->pdf->setOption($key, $value);
    }

    public function fillContent($content, $values)
    {
        $contentFill = $content;
        foreach ($values as $name => $value) {
            $contentFill = str_replace("#_".$name, $value, $contentFill);
        }
        return $contentFill;
    }

    public function generate($title='Reporte', $format='inline')
    {
        $contentFill = $this->fillContent($this->content, $this->values);
        $this->pdf->loadHTML($contentFill);


        if( $format=='inline') {
            return $this->pdf->inline("{$title}.pdf");
        }

        if( $format=='output') {
            return $this->pdf->output();
        }

        if( $format=='b64') {
            return base64_encode($this->pdf->output());
        }
    }
}
