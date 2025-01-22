<?php

namespace Modules\Epidemio\Models;

use App\SIGH\Models\Common\CuentaAtencion as CuentaModel;
use Modules\Epidemio\Models\Diabetes\Seguimiento;
use App\SIGH\Models\Common\Atencion;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EpiCuentaAtencion extends CuentaModel
{

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdCuentaAtencion')->withDefault();
    }

    public function epiPaciente(): BelongsTo
    {
        return $this->belongsTo(EpiPaciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }

    public function seguimientoDiabetes()
    {
        return $this->hasOne(Seguimiento::class, 'IdCuentaAtencion', 'IdCuentaAtencion')->withDefault();
    }
}
