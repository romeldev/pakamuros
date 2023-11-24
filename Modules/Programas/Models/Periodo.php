<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Paciente;

class Periodo extends ModelBase {

    protected $table = 'pro_periodos';

    protected $primaryKey = 'IdPeriodo';

    public $timestamps = false;

    protected $fillable = [
        'IdPrograma',
        'FechaApertura',
        'FechaCierre',
        'IdAtencionApertura',
        'IdAtencionCierre',
        'IdPaciente',
    ];

    protected $casts = [
        'IdPrograma' => 'integer',
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdAtencionApertura' => 'integer',
        'IdAtencionCierre' => 'integer',
        'IdPaciente' => 'integer',
    ];

    public function programa()
    {
        return $this->belongsTo(Programa::class, 'IdPrograma', 'IdPrograma');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function atencionApertura()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencionApertura', 'IdAtencion');
    }

    public function atencionCierre()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencionCierre', 'IdAtencion');
    }

    public function controles()
    {
        return $this->hasMany(Control::class, 'IdPeriodo', 'IdPeriodo');
    }
}
