<?php

namespace Modules\SIS\Services;

use Modules\SISPRO\Models\FuaProcedimiento;

class ProcedimientoFrameBuilder extends AbstractDetailFrameBuilder
{
    public function build(object $detail, bool $toString)
    {
        if (!$detail instanceof FuaProcedimiento) {
            throw new \InvalidArgumentException("Expected instance of ".FuaProcedimiento::class);
        }

        $data = [];

        // 1. Id de la atención a la que pertenece (S)
        $data[1] = $detail->IdFua;

        // 2. Código CPMS del procedimiento (S)
        $data[2] = $detail->CodigoCPMS;

        // 3. Correlativo del diagnóstico al que pertenece (S)
        $data[3] = $detail->NumeroDx;

        // 4. Cantidad prescrita (S)
        $data[4] = $detail->CantidadPrescrita;

        // 5. Cantidad entregada (S)
        $data[5] = $detail->CantidadEjecutada;

        // 6. Lote de Insumo (N)
        $data[6] = $detail->Resultado;

        return $toString ? implode('|', $data) : $data;
    }
}
