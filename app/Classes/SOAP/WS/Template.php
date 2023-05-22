<?php

namespace App\Classes\SOAP\WS;

class Template
{
    public function xml($template, $data = [], $mergeData = [])
    {
       return self::render('xml.'.$template, $data ,$mergeData);
    }
    private function render($view, $data = [], $mergeData = [])
    {
        view()->addLocation(__DIR__ . '/Templates');
        return view($view, compact('data'), $mergeData)->render();
    }
}
