<?php

namespace Modules\Reporte\Models\Sem;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\TipoServicio;

class AtencionEmergencia extends Atencion
{
    protected static function booted()
    {
        static::addGlobalScope('SoloEmergencia', function ($query) {
            $query->whereNotNull('FechaEgreso')
                ->where('IdTipoServicio', TipoServicio::EMERGENCIA)
                ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ;
        });
    }

    public function getSemSexoAttribute()
    {
        return $this->Paciente->IdTipoSexo;
    }

    public function getSemEdadAttribute()
    {
        return $this->Edad;
    }

    public function getSemTipoEdadAttribute()
    {
        return $this->IdTipoEdad;
    }

    public function getSemNombAttribute()
    {
        return $this->Paciente->Nombres;
    }

    public function getSemApellAttribute()
    {
        return $this->Paciente->Apellidos;
    }

    public function getSemDireccAttribute()
    {
        return $this->Paciente->DireccionDomicilio;
    }

}

