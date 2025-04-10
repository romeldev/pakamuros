<?php

namespace Modules\SIS\Services;

use Modules\SISPRO\Models\FuaDiagnostico;

class DiagnosticoFrameBuilder extends AbstractDetailFrameBuilder
{
    public function build(object $detail, bool $toString)
    {
        if (!$detail instanceof FuaDiagnostico) {
            throw new \InvalidArgumentException("Expected instance of ".FuaDiagnostico::class);
        }

        $data = [];

        // 1. Id de la atención a la que pertenece (S)
        $data[1] = $detail->IdFua;

        // 2. Código del diagnóstico (S)
        $data[2] = $detail->CodigoDx;

        // 3. Número correlativo del diagnóstico (S)
        $data[3] = $detail->NumeroDx;

        // 4. Tipo según el movimiento (S)
        $data[4] = $detail->TipoIE;

        // 5. Tipo de diagnóstico (S)
        $data[5] = $detail->CodigoDPR;

        return $toString ? implode('|', $data) : $data;
    }
}
