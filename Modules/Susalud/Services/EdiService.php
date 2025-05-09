<?php

namespace Modules\Susalud\Services;

class EdiService
{
    private String $elementDelimiter = '*';
    private String $componentDelimiter = ':';
    private String $segmentTerminator = '~';

    public function __construct()
    {
        // Constructor code here
    }

    public function parse(String $ediString) : array
    {
        $segments = explode($this->segmentTerminator, $ediString);

        $parsed = [];

        $componentDelimiter = $this->componentDelimiter;

        foreach ($segments as $rawSegment) {
            $elements = explode($this->elementDelimiter, $rawSegment);
            $segmentId = array_shift($elements);
            $parsed[] = [
                'segment' => $segmentId,
                'raw' => $rawSegment,
                'elements' => array_map(function ($el) use ($componentDelimiter) {
                    // Opción: también puedes dividir los subcomponentes si deseas
                    return strpos($el, $componentDelimiter) !== false ? explode($componentDelimiter, $el) : $el;
                }, $elements)
            ];
        }

        return $parsed;
    }
}
