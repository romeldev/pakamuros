<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Paciente;

class GestantePeriodo extends ModelBase
{
    protected $table = 'gestante_periodos';

    protected $primaryKey = 'IdPeriodo';

    public $timestamps = false;

    protected $fillable = [
        'FechaApertura',
        'FechaCierre',
        'IdAtencionApertura',
        'IdAtencionCierre',
        'IdPaciente',
    ];

    protected $casts = [
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdAtencionApertura' => 'integer',
        'IdAtencionCierre' => 'integer',
        'IdPaciente' => 'integer',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente');
    }

    public function entrevista()
    {
        return $this->hasOne(GestanteEntrevista::class, 'IdPeriodo')->withDefault();
    }

    public function controles()
    {
        return $this->hasMany(GestanteControl::class, 'IdPeriodo');
    }
}
