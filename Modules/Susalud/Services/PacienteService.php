<?php

namespace Modules\Susalud\Services;

use App\SIGH\Models\Common\Paciente;

class PacienteService
{
    public function allByDocumento(string $nroDocumento, $idTipoDocumento = null)
    {
        return Paciente::where('NroDocumento', $nroDocumento)
            ->when($idTipoDocumento, function ($query, $value) {
                return $query->where('IdDocIdentidad', $value);
            });
    }

    public function allByApellidosNombres(string $apellidosNombres)
    {
        $apellidosNombres = str_replace(' ', '', $apellidosNombres);
        return Paciente::whereRaw(
            "
        REPLACE(
            ISNULL(ApellidoPaterno, '') +
            ISNULL(ApellidoMaterno, '') +
            ISNULL(PrimerNombre, '') +
            ISNULL(SegundoNombre, '') +
            ISNULL(TercerNombre, ''), 
            ' ', ''
        ) LIKE ?",
            ["%{$apellidosNombres}%"]
        );
    }
}
