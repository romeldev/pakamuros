<?php

namespace Modules\Farmacia\Models;

class TipoVenta
{
    const PREVENTA = "P";
    const VENTADIRECTA = "D";
    const VENTASINPLAN = "N";

    public STATIC function DisplaySelect() : array
    {
        return [
            [
                "value" => self::PREVENTA,
                "text" => "PRE-VENTA (Pagantes)"
            ],
            [
                "value" => self::VENTADIRECTA,
                "text" => "VENTA (TIENE SEGURO)"
            ],
            [
                "value" => self::VENTASINPLAN,
                "text" => "VENTA (SIN FTE. FINANCIAMIENTO)"
            ]
        ];
    }
}
