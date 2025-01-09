<?php

namespace Modules\Refcon\Services;

interface RefeconServiceInterface
{
    public function generaReferencia();

    public function estadoReferencia();

    public function consultaEstadoReferncia();

    public function recibirRefernciaPaciente();
    
}