<?php

namespace Modules\SIS\Services;

use Modules\SISPRO\Models\FuaServicioAdicional;

class ServicioAdicionalFrameBuilder extends AbstractDetailFrameBuilder
{
    public function build(object $detail, bool $toString)
    {
        if (!$detail instanceof FuaServicioAdicional) {
            throw new \InvalidArgumentException("Expected instance of ".FuaServicioAdicional::class);
        }

        $data = [];

        // 1. Id de la atención a la que pertenece (S)
        $data[1] = $detail->IdFua;

        // 2. Código del servicio prestado (S)
        $data[2] = $detail->Codigo;

        return $toString ? implode('|', $data) : $data;
    }
}
