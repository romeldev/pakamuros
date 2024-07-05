<?php

namespace Modules\Reporte\Models\Sem;

class Maestro
{
    public function TipoDoc() {
        return [
            'COD_DOC' => 1, 'DES_DOC' => 'DNI',
            'COD_DOC' => 2, 'DES_DOC' => 'CARNÉ DE EXTRANJERIA',
            'COD_DOC' => 3, 'DES_DOC' => 'PASAPORTE',
            'COD_DOC' => 0, 'DES_DOC' => '< SIN DOCUMENTO NACIONAL >',
            'COD_DOC' => 9, 'DES_DOC' => '< SIN DOCUMENTO EXTRANJERO > ', 
        ];
    }
}

