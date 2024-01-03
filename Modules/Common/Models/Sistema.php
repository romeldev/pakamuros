<?php
namespace Modules\Common\Models;

use App\Models\ModelSIGH;

class Sistema extends ModelSIGH {

    public $parametros;

    public function __construct()
    {
        $this->reload();
    }

    public function reload()
    {
        $this->parametros = Parametro::all();
    }

    public function getValue($key)
    {
        $parts = explode('.', $key);
        if(count($parts)!=2) return null;
        $param = $this->parametros->where('Tipo', $parts[0])->where('Codigo', $parts[1])->first();
        return $param? $param->ValorTexto: null;
    }

    public function updateValue($key, $value)
    {
        $parts = explode('.', $key);
        $parametro = Parametro::updateOrCreate([
            'Tipo' => $parts[0],
            'Codigo' => $parts[1],
        ], [
            'ValorTexto' => $value,
        ]);

        // encontrar el index del parametro en la coleccion
        $index = $this->parametros->search(function($item, $key) use ($parametro) {
            return $item->IdParametro == $parametro->IdParametro;
        });

        if($index!==false) {
            // reemplazar el parametro en la coleccion
            $this->parametros->splice($index, 1, [$parametro]);
        }else {
            // agregar parametro a la coleccion
            $this->parametros->push($parametro);
        }
    }

    public function saveGeneral($request)
    {
        $this->updateValue('DATOS_GENERALES.NOMBRE_ANIO', $request->NombreAnio);
        $this->updateValue('DATOS_GENERALES.NOMBRE', $request->Nombre);
        $this->updateValue('DATOS_GENERALES.DIRECCION', $request->Direccion);
        $this->updateValue('DATOS_GENERALES.TELEFONO', $request->Telefono);
        $this->updateValue('DATOS_GENERALES.CODIGO', $request->Codigo);
        $this->updateValue('DATOS_GENERALES.RUC_EESS', $request->Ruc);
    }

    public function saveReniec($request)
    {
        $this->updateValue('RENIEC.APP', $request->App);
        $this->updateValue('RENIEC.USUARIO', $request->Usuario);
        $this->updateValue('RENIEC.CLAVE', $request->Clave);
    }

    public function getGeneralAttribute()
    {
        return (object)[
            'Nombre' => $this->getValue('DATOS_GENERALES.NOMBRE'),
            'Direccion' => $this->getValue('DATOS_GENERALES.DIRECCION'),
            'Telefono' => $this->getValue('DATOS_GENERALES.TELEFONO'),
            'Codigo' => $this->getValue('DATOS_GENERALES.CODIGO'),
            'Ruc' => $this->getValue('DATOS_GENERALES.RUC_EESS'),
            'NombreAnio' => $this->getValue('DATOS_GENERALES.NOMBRE_ANIO'),
        ];
    }

    public function getReniecAttribute()
    {
        return (object)[
            'App' => $this->getValue('RENIEC.APP'),
            'Usuario' => $this->getValue('RENIEC.USUARIO'),
            'Clave' => $this->getValue('RENIEC.CLAVE'),
        ];
    }
}
