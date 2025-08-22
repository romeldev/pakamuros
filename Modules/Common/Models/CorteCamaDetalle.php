<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Diagnostico;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Common\Servicio;
use Modules\Enfermeria\Models\EstadoCama;
use Modules\Enfermeria\Models\TipoCama;
use Modules\Hospitalizacion\Entities\Cama;

class CorteCamaDetalle extends ModelSIGH
{
    protected $table = 'CorteCamaDetalle';

    protected $primaryKey = 'IdCorteCamaDetalle';

    protected $fillable = [
        'IdCorteCama',
        'IdCama',
        'EsAislado',
        'EsVirtual',
        'ConOxigeno',
        'ConVentilador',
        'IdPaciente',
        'EquipoMulti',
        'MonitorFetal',
        'BombaInfusion',
        'IdEstadoCama',
        'IdServicioPropietario',
        'IdServicioUbicacionActual',
        'Dx'
    ];
    protected $casts = [
        'Dx' => 'array',
    ];
    public function corte()
    {
        return $this->belongsTo(CorteCama::class, 'IdCorteCama');
    }
    public function estadocama()
    {
        return $this->hasOne(EstadoCama::class, 'IdEstadoCama', 'IdEstadoCama');
    }
    public function cama()
    {
        return $this->hasOne(Cama::class, 'IdCama', 'IdCama');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }
    public function pacienteCamas()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }
    public function servicioCamasProp()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioPropietario', 'IdServicio');
    }
    public function servicioCamas()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioUbicacionActual', 'IdServicio');
    }
    public function tipocama()
    {
        return $this->belongsTo(TipoCama::class, 'IdTiposCama', 'IdTipoCama');
    }
}
