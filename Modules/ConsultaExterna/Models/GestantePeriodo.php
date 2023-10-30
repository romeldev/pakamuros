<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelBase;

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
    ];

    protected $casts = [
        'FechaApertura' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdAtencionApertura' => 'integer',
        'IdAtencionCierre' => 'integer',
    ];

    public function entrevista()
    {
        return $this->hasOne(GestanteEntrevista::class, 'IdPeriodo')->withDefault();
    }

    public function controles()
    {
        return $this->hasMany(GestanteControl::class, 'IdPeriodo');
    }
}
