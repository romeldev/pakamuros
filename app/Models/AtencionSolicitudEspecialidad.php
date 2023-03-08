<?php

namespace App\Models;

class AtencionSolicitudEspecialidad extends ModelSIGH
{
    protected $table = 'AtencionesSolicitudEspecialidades';
    protected $primaryKey = 'IdSolicitudEspecialidad';

    protected $casts = [
        'IdAtencion'        => 'integer',
        'IdEspecialidad'    => 'integer',
        'IdUsuario'         => 'integer',
        'IdEstado'          => 'integer',
        'IdDiagnostico'     => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad');
    }
}
