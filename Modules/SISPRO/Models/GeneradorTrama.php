<?php

namespace Modules\SISPRO\Models;

use Modules\SISPRO\Models\Maestra\DiccionarioTrama;

class GeneradorTrama {

    public $context;

    public $struct;

    public static function diccionario()
    {
        return cache()->rememberForever('DiccionarioTramas', function () {
            return DiccionarioTrama::all();
        });
    }

    public function __construct($context)
    {
        $this->context = $context;
        $this->struct = self::diccionario()->where('Grupo', $context)->mapWithKeys(function($item){
            return [$item->Indice => $item];
        });
    }

    public function getStruct()
    {
        return $this->struct;
    }

    public function buildTrama()
    {
        $parts = [];

        foreach($this->struct as $item)
        {
            $parts[] = $item->Valor;
        }
        // dd($parts);
        return implode('|', $parts);
    }

    public function setValue($index, $value)
    {
        // $model = $this->struct->where('Indice', $index)->first();
        $model = $this->struct->get($index);
        $model->Valor = $value;
        return $model;
    }

    public function getParts()
    {
        return $this->struct->mapWithKeys(function ($item, $key) {
            return [$key => $item->Valor];
        })->toArray();
    }

    public function decode($data)
    {
        $parts = explode('|', $data);

        foreach($parts as $key => $value)
        {
            $this->setValue($key+1, $value);
        }
        return $this->struct;
    }

    public function print()
    {
        $lines = [];
        foreach($this->struct as $item)
        {

            $lines[$item->Indice.' = '.$item->Valor] = $item->toArray();
        }

        dd($lines);
    }
}
