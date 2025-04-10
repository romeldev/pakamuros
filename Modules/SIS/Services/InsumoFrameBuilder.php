<?php

namespace Modules\SIS\Services;

use Modules\SISPRO\Models\FuaInsumo;

class InsumoFrameBuilder extends AbstractDetailFrameBuilder
{
    public function build(object $detail, bool $toString)
    {
        if (!$detail instanceof FuaInsumo) {
            throw new \InvalidArgumentException("Expected instance of ".FuaInsumo::class);
        }

        $data = [];

        // 1. Id de la atención a la que pertenece (S)
        $data[1] = $detail->IdFua;

        // 2. Código del insumo (S)
        $data[2] = $detail->Codigo;

        // 3. Correlativo del diagnóstico al que pertenece (S)
        $data[3] = $detail->NumeroDx;

        // 4. Cantidad prescrita (S)
        $data[4] = $detail->CantidadPrescrita;

        // 5. Cantidad entregada (S)
        $data[5] = $detail->CantidadEntregada;

        // 6. Lote de Insumo (N)
        $data[6] = null;

        // 7. Número de serie del insumo (N)
        $data[7] = null;

        // 8. Registro sanitario (N)
        $data[8] = null;

        // 9. Fecha de vencimiento del Insumo (N)
        $data[9] = null;

        // 10. Indicador si tiene datos de D.A. (S)
        // Nro. 360-MINSA. en base a la Resolución Ministerial N.º 4512024-MINSA de fecha 02/07/2024
        $data[10] = 'N';

        return $toString ? implode('|', $data) : $data;
    }
}
