<?php

namespace Modules\SIS\Services;

use Modules\SISPRO\Models\FuaMedicamento;

class MedicamentoFrameBuilder extends AbstractDetailFrameBuilder
{
    public function build(object $detail, bool $toString)
    {
        if (!$detail instanceof FuaMedicamento) {
            throw new \InvalidArgumentException("Expected instance of ".FuaMedicamento::class);
        }

        $data = [];

        // 1. Id de la atención a la que pertenece (S)
        $data[1] = $detail->IdFua;

        // 2. Código del medicamento (S)
        $data[2] = $detail->Codigo;

        // 3. Correlativo del diagnóstico al que pertenece (S)
        $data[3] = $detail->NumeroDx;

        // 4. Cantidad prescrita (S)
        $data[4] = $detail->CantidadPrescrita;

        // 5. Cantidad entregada (S)
        $data[5] = $detail->CantidadEntregada;

        // 6. Fecha de petitorio
        $data[6] = null;

        // 7. Número de documento de petitorio
        $data[7] = null;

        // 8. Lote del medicamento
        $data[8] = null;

        // 9. Número de serie del medicamento
        $data[9] = null;

        // 10. Registro sanitario del medicamento
        $data[10] = null;

        // 11. Fecha de vencimiento del medicamento
        $data[11] = null;

        // Indicador si tiene datos de D.A. (S)
        // Nro. 360-MINSA. en base a la Resolución Ministerial Nro 4512024-MINSA de fecha 02/07/2024
        $data[12] = 'N';

        return $toString ? implode('|', $data) : $data;
    }
}
