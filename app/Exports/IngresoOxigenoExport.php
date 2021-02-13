<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class IngresoOxigenoExport implements FromCollection
{
    protected $movimientos;

    public function __construct(Collection $movimientos)
    {
        $this->movimientos = $movimientos;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $rpta = Array();

        $rpta[] = collect([
            "tipo_kardex"       =>  "TIPO KARDEX",
            "tipo_movimiento"   =>  "T. MOVIMIENTO",
            "fecha"             =>  "FECHA",
            "hora"              =>  "HORA",
            "servicio"          =>  "SERVICIO",
            "tipo_contenedor"   =>  "CONTENEDOR",
            "serie"             =>  "SERIE",
            "capacidad"         =>  "CAPACIDAD (m3)",
            "cantidad"          =>  "CANTIDAD (m3)",
            "saldo"             =>  "SALDO (m3)",
            "planta_productora" =>  "SERIE PLANTA",
        ]);

        foreach ($this->movimientos as $movimiento)
        {
            $rpta[] = collect([
                "tipo_kardex"       =>  $movimiento->tipo_movimiento->tipo == "E"?"INGRESO":"SALIDA",
                "tipo_movimiento"   =>  $movimiento->tipo_movimiento->descripcion,
                "fecha"             =>  $movimiento->fecha->format('d-m-Y'),
                "hora"              =>  substr($movimiento->hora, 0, 8),
                "servicio"          =>  $movimiento->servicio_des,
                "tipo_contenedor"   =>  $movimiento->contenedor->tipo_contenedor->descripcion,
                "serie"             =>  $movimiento->contenedor->serie,
                "capacidad"         =>  $movimiento->contenedor->capacidad,
                "cantidad"          =>  $movimiento->cantidad,
                "saldo"             =>  $movimiento->saldo,
                "planta_productora" =>  $movimiento->planta_productora->serie,
            ]);
        }
        return collect($rpta);
    }
}
