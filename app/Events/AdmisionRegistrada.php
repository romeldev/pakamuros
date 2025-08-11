<?php

namespace App\Events;

class AdmisionRegistrada
{
    public int $idAtencion;

    public function __construct(int $idAtencion)
    {
        $this->idAtencion = $idAtencion;
    }
}
