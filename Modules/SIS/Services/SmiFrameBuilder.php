<?php

namespace Modules\SIS\Services;

use Modules\SISPRO\Models\FuaSmi;

class SmiFrameBuilder extends AbstractDetailFrameBuilder
{
    public function build(object $detail, bool $toString)
    {
        if (!$detail instanceof FuaSmi) {
            throw new \InvalidArgumentException("Expected instance of ".FuaSmi::class);
        }

        $data = [];

        // 1. Id de la atención a la que pertenece (S)
        $data[1] = $detail->IdFua;

        // 2. Código de la actividad preventiva (S)
        $data[2] = $detail->Codigo;

        // 3. Resultado del SMI (S)
        $data[3] = $detail->Resultado;

        return $toString ? implode('|', $data) : $data;
    }
}
